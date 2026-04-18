<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\KmlStatus;

class KmlController extends Controller
{
    public function generate(Request $request)
    {
        $data = $request->validate([
            'business_name' => 'required|string',
            'address'       => 'nullable|string',
            'phone'         => 'nullable|string',
            'about'         => 'nullable|string',
            'services'      => 'nullable|array',
            'website'       => 'nullable|string',
            'gbp_url'       => 'nullable|string',
            'social_profiles' => 'nullable|array',
            'map_settings'  => 'required|array',
            'map_settings.radii_miles'          => 'required|array|min:1',
            'map_settings.grid.points_per_ring' => 'required|integer|min:3',
            'map_settings.poi_categories'       => 'required|array|min:1',
            'map_settings.poi_limit_per_type'   => 'nullable|integer|min:1',
            'map_settings.service_points'       => 'required|array|min:1',
            'map_settings.service_limit_per_keyword' => 'nullable|integer|min:1',
            'map_settings.circle_style.fill_color' => 'nullable|string',
            'map_settings.circle_style.line_color' => 'nullable|string',
            'map_settings.circle_style.line_width' => 'nullable|integer'
        ]);

        $business  = $data['business_name'];
        $radii     = $data['map_settings']['radii_miles'];
        $radius    = (float)$radii[0];
        $pointsPer = (int)$data['map_settings']['grid']['points_per_ring'];
        $categories= $data['map_settings']['poi_categories'];
        $poiLimit  = (int)($data['map_settings']['poi_limit_per_type'] ?? 5);
        $services  = $data['map_settings']['service_points'];
        $svcLimit  = (int)($data['map_settings']['service_limit_per_keyword'] ?? 5);
        $style     = $data['map_settings']['circle_style'] ?? [];

        $description = $this->buildBusinessDescription($data);

        [$lat,$lng] = $this->resolveCenter(
            $data['map_settings']['center_coordinates'] ?? null,
            $data['address'] ?? null
        );
        if(!$lat || !$lng){
            return response()->json(['error'=>'Could not resolve center coordinates'],422);
        }

        $grid = $this->generateGridPoints($lat,$lng,$radii,$pointsPer);

        // POIs
        $pois = [];
        foreach ($categories as $cat){
            $pois = array_merge($pois,
                $this->fetchPlacesByType($cat,$grid,$poiLimit,$lat,$lng,$radius)
            );
        }
        $pois = $this->dedupe($pois);

        // Services snapped to circle
        $serviceResults = $this->fetchServicePlaces($services,$lat,$lng,$radius,$svcLimit);
        $perimeterCoords = $this->circleCoords($lat,$lng,$radius*1609.344,count($serviceResults));
        foreach($serviceResults as $i=>&$s){
            if(isset($perimeterCoords[$i])){
                $s['lat']=$perimeterCoords[$i][0];
                $s['lng']=$perimeterCoords[$i][1];
            }
        }

        // Build routes: up to 3 per category
        $routes = [];
        $grouped = [];
        foreach ($pois as $p) {
            $catKey = strtolower($p['category'] ?? 'generic');
            $grouped[$catKey][] = $p;
        }
        foreach ($grouped as $cat => $catPois) {
            $take = array_slice($catPois, 0, 3);
            foreach ($take as $p) {
                $polylinePoints = $this->fetchRoutePolyline($p['lat'], $p['lng'], $lat, $lng);
                if ($polylinePoints) {
                    $routes[] = [
                        'from' => $p['name'],
                        'to'   => $business,
                        'coords' => $polylinePoints,
                        'category' => $cat
                    ];
                }
            }
        }

        $kml = $this->buildKml($business,$lat,$lng,$radius,$style,$serviceResults,$pois,$description,$routes,$services);

        // ---------- Save to S3 ----------
        $filename = 'kml/' . uniqid('map_') . '.kml';
        Storage::disk('s3')->put($filename, $kml, 'public');
        $s3Url = Storage::disk('s3')->url($filename);

        // ---------- Insert DB entry ----------
        KmlStatus::create([
            's3_uri' => $s3Url,
            'uploaded_to_mymaps' => 0,
            'business_info' => json_encode($data),
        ]);

        return response()->json([
            'success' => true,
            's3_url'  => $s3Url
        ]);
    }

    /* ------------------- Helpers ------------------- */

    protected function buildBusinessDescription(array $data): string
    {
        $services = isset($data['services']) ? implode("\n", $data['services']) : '';
        $social   = isset($data['social_profiles']) ? implode("\n", $data['social_profiles']) : '';
        $about    = $data['about'] ?? '';
        $phone    = $data['phone'] ?? '';
        $address  = $data['address'] ?? '';
        $website  = $data['website'] ?? '';
        $gbp      = $data['gbp_url'] ?? '';

        return <<<CDATA
<![CDATA[
Business Name:
{$data['business_name']}

Address:
{$address}

Contact Number:
{$phone}

About us:
{$about}

Services:
{$services}

Business Website:
{$website}

Google Business Profile:
{$gbp}

Social Profiles:
{$social}
]]>
CDATA;
    }

    protected function resolveCenter(?array $coords,?string $address):array{
        if($coords && isset($coords[0],$coords[1])) return [(float)$coords[0],(float)$coords[1]];
        if(!$address) return [null,null];
        $key = env('GOOGLE_GEOCODING_KEY');
        $res = Http::get('https://maps.googleapis.com/maps/api/geocode/json',[
            'address'=>$address,'key'=>$key
        ])->json();
        $loc = $res['results'][0]['geometry']['location'] ?? null;
        return $loc ? [(float)$loc['lat'],(float)$loc['lng']] : [null,null];
    }

    protected function generateGridPoints(float $lat,float $lng,array $radii,int $points):array{
        $R = 6371000.0; $out=[];
        foreach($radii as $rm){
            $d = ($rm*1609.344)/$R;
            for($i=0;$i<$points;$i++){
                $b = deg2rad($i*(360/$points));
                $lat1 = deg2rad($lat);
                $lng1 = deg2rad($lng);
                $pLat = asin(sin($lat1)*cos($d)+cos($lat1)*sin($d)*cos($b));
                $pLng = $lng1 + atan2(
                    sin($b)*sin($d)*cos($lat1),
                    cos($d)-sin($lat1)*sin($pLat)
                );
                $out[]=['lat'=>rad2deg($pLat),'lng'=>rad2deg($pLng)];
            }
        }
        return $out;
    }

    protected function fetchPlacesByType(string $cat,array $grid,int $limit,float $centerLat=null,float $centerLng=null,float $radiusMiles=null):array {
        $key = env('GOOGLE_PLACES_KEY');
        $type = strtolower(rtrim($cat,'s'));
        $out=[]; $seen=[];
        $largeTypes = ['airport','park','shopping_mall','train_station','bus_station','subway_station'];

        if (in_array($type, $largeTypes) && $centerLat && $centerLng && $radiusMiles) {
            $meters = min(50000, $radiusMiles*1609.344);
            $res = Http::get('https://maps.googleapis.com/maps/api/place/nearbysearch/json',[
                'location'=>"$centerLat,$centerLng",
                'radius'=>$meters,
                'type'=>$type,
                'key'=>$key
            ])->json();
            foreach($res['results']??[] as $r){
                if(count($out)>=$limit) break;
                $pid=$r['place_id']??'';
                if(isset($seen[$pid])) continue;
                $seen[$pid]=1;
                $out[]=[
                    'name'=>$r['name']??'Unknown',
                    'lat'=>$r['geometry']['location']['lat']??0,
                    'lng'=>$r['geometry']['location']['lng']??0,
                    'vicinity'=>$r['vicinity']??'',
                    'category'=>$cat
                ];
            }
            return $out;
        }

        foreach($grid as $g){
            if(count($out)>=$limit) break;
            $res = Http::get('https://maps.googleapis.com/maps/api/place/nearbysearch/json',[
                'location'=>"{$g['lat']},{$g['lng']}",
                'radius'=>1000,
                'type'=>$type,
                'key'=>$key
            ])->json();
            foreach($res['results']??[] as $r){
                if(count($out)>=$limit) break;
                $pid=$r['place_id']??'';
                if(isset($seen[$pid])) continue;
                $seen[$pid]=1;
                $out[]=[
                    'name'=>$r['name']??'Unknown',
                    'lat'=>$r['geometry']['location']['lat']??0,
                    'lng'=>$r['geometry']['location']['lng']??0,
                    'vicinity'=>$r['vicinity']??'',
                    'category'=>$cat
                ];
            }
        }
        return $out;
    }

    protected function fetchServicePlaces(array $keywords,float $lat,float $lng,float $radius,int $limit):array{
        $key = env('GOOGLE_PLACES_KEY'); $all=[];
        $meters = (int)($radius*1609.344);
        foreach($keywords as $kw){
            $res = Http::get('https://maps.googleapis.com/maps/api/place/nearbysearch/json',[
                'location'=>"$lat,$lng",
                'radius'=>$meters,
                'keyword'=>$kw,
                'key'=>$key
            ])->json();
            foreach(($res['results']??[]) as $r){
                if(count($all)>=$limit*count($keywords)) break;
                $all[]=[
                    'name'=>$r['name']??$kw,
                    'keyword'=>$kw,
                    'lat'=>$r['geometry']['location']['lat']??0,
                    'lng'=>$r['geometry']['location']['lng']??0,
                    'vicinity'=>$r['vicinity']??''
                ];
            }
        }
        return $all;
    }

    protected function dedupe(array $arr):array{
        $seen=[];$out=[];
        foreach($arr as $a){
            $k=round($a['lat'],5).'|'.round($a['lng'],5);
            if(isset($seen[$k])) continue;
            $seen[$k]=1; $out[]=$a;
        }
        return $out;
    }

    protected function circleCoords(float $lat,float $lng,float $radius,int $points):array{
        $R=6371000.0; $coords=[];
        $latRad=deg2rad($lat); $d=$radius/$R;
        for($i=0;$i<$points;$i++){
            $b=deg2rad($i*(360/$points));
            $pLat=asin(sin($latRad)*cos($d)+cos($latRad)*sin($d)*cos($b));
            $pLng=deg2rad($lng)+atan2(
                sin($b)*sin($d)*cos($latRad),
                cos($d)-sin($latRad)*sin($pLat)
            );
            $coords[]=[rad2deg($pLat),rad2deg($pLng)];
        }
        $coords[]=$coords[0];
        return $coords;
    }

    /* ---------- Directions API v2 & polyline decode ---------- */

    protected function fetchRoutePolyline(float $fromLat,float $fromLng,float $toLat,float $toLng):?array {
        $key = env('GOOGLE_DIRECTIONS_KEY');
        if (!$key) return null;

        $res = Http::withHeaders([
            'X-Goog-Api-Key' => $key,
            'X-Goog-FieldMask' => 'routes.polyline'
        ])->post('https://routes.googleapis.com/directions/v2:computeRoutes', [
            'origin' => ['location' => ['latLng' => ['latitude' => $fromLat, 'longitude' => $fromLng]]],
            'destination' => ['location' => ['latLng' => ['latitude' => $toLat, 'longitude' => $toLng]]],
            'travelMode' => 'DRIVE'
        ])->json();

        $points = $res['routes'][0]['polyline']['encodedPolyline'] ?? null;
        return $points ? $this->decodePolyline($points) : null;
    }

    protected function decodePolyline(string $polyline):array {
        $out=[]; $index=0; $len=strlen($polyline); $lat=0; $lng=0;
        while($index<$len){
            $b=$shift=$result=0;
            do{
                $b = ord($polyline[$index++]) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20);
            $dlat = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $lat += $dlat;

            $shift = $result = 0;
            do{
                $b = ord($polyline[$index++]) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20);
            $dlng = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $lng += $dlng;

            $out[] = [$lat * 1e-5, $lng * 1e-5];
        }
        return $out;
    }

    /* ---------- Build KML ---------- */

    protected function buildKml(
        string $business,float $lat,float $lng,float $radius,
        array $style,array $services,array $pois,string $desc,array $routes, array $servicePoints
    ): string {
        $fill = $style['fill_color'] ?? '00000000';
        $line = $style['line_color'] ?? 'ff0000ff';
        $width= $style['line_width'] ?? 3;
        $coords = $this->circleCoords($lat,$lng,$radius*1609.344,72);
        $coordStr = implode(' ',array_map(fn($c)=>"{$c[1]},{$c[0]},0",$coords));

        $stylesXml = <<<XML
<Style id="business"><IconStyle><Icon><href>http://maps.google.com/mapfiles/kml/shapes/homegardenbusiness.png</href></Icon></IconStyle></Style>
<Style id="service_blue"><IconStyle><Icon><href>https://maps.gstatic.com/mapfiles/place_api/icons/v1/png_71/gym-71.png</href></Icon></IconStyle></Style>
XML;

        // category icons
        $iconMap = [
            "hospital"=>"hospital-71.png","cafe"=>"cafe-71.png","restaurant"=>"restaurant-71.png","bank"=>"bank-71.png","atm"=>"atm-71.png",
            "museum"=>"museum-71.png","lodging"=>"lodging-71.png","school"=>"school-71.png","gym"=>"generic_business-71.png","bar"=>"bar-71.png",
            "library"=>"library-71.png","pharmacy"=>"pharmacy-71.png","police"=>"police-71.png","airport"=>"airport-71.png","park"=>"park-71.png",
            "shopping_mall"=>"shopping-71.png","fire_station"=>"generic_business-71.png","post_office"=>"generic_business-71.png",
            "train_station"=>"train-71.png","bus_station"=>"bus-71.png","subway_station"=>"generic_business-71.png","taxi_stand"=>"generic_business-71.png",
            "parking"=>"parking-71.png","supermarket"=>"shopping-71.png","convenience_store"=>"shopping-71.png","bakery"=>"generic_business-71.png",
            "gas_station"=>"gas_station-71.png","car_rental"=>"generic_business-71.png","car_repair"=>"generic_business-71.png",
            "church"=>"generic_business-71.png","mosque"=>"generic_business-71.png","hindu_temple"=>"generic_business-71.png","synagogue"=>"generic_business-71.png"
        ];

        $routeColors = [
            'hospital' => 'ff0000ff','cafe' => 'ff00ff00','restaurant' => 'ff00ffff','bank' => 'ffff0000','atm' => 'ff00ffff',
            'airport' => 'ffff00ff','park' => 'ff888888','shopping_mall' => 'ffffff00','school' => 'ff800080',
            'museum' => 'ff6600ff','gym' => 'ff00ccff','pharmacy' => 'ffcc00ff','lodging' => 'ff3366ff','generic' => 'ff00ffff'
        ];

        $uniqueCats = array_unique(array_map(fn($p) => strtolower($p['category'] ?? 'generic'), $pois));
        foreach ($uniqueCats as $cat) {
            $iconFile = $iconMap[$cat] ?? 'generic_business-71.png';
            $iconUrl  = "https://maps.gstatic.com/mapfiles/place_api/icons/v1/png_71/{$iconFile}";
            $stylesXml .= "<Style id=\"poi_{$cat}\"><IconStyle><Icon><href>{$iconUrl}</href></Icon></IconStyle></Style>";
        }

        foreach ($routeColors as $cat => $c) {
            $stylesXml .= "<Style id=\"route_{$cat}\"><LineStyle><color>{$c}</color><width>5</width></LineStyle></Style>";
        }

        $polygon = <<<XML
<Placemark>
 <name>Service Area</name>
 <Style><LineStyle><color>{$line}</color><width>{$width}</width></LineStyle><PolyStyle><color>{$fill}</color></PolyStyle></Style>
 <Polygon><outerBoundaryIs><LinearRing><coordinates>{$coordStr}</coordinates></LinearRing></outerBoundaryIs></Polygon>
</Placemark>
XML;

        $businessPin = <<<XML
<Placemark>
 <name><![CDATA[{$business}]]></name>
 <description>{$desc}</description>
 <styleUrl>#business</styleUrl>
 <Point><coordinates>{$lng},{$lat},0</coordinates></Point>
</Placemark>
XML;

        $placemarks = '';
        $keywords = $servicePoints;
        $kwCount = count($keywords);
        $idx = 0;

        foreach ($services as $s) {
            if ($kwCount === 0) continue;
            $label = htmlspecialchars($keywords[$idx % $kwCount]);
            $idx++;

            $placemarks .= "<Placemark>
                <name><![CDATA[{$label}]]></name>
                <description>{$desc}</description>
                <styleUrl>#service_blue</styleUrl>
                <Point><coordinates>{$s['lng']},{$s['lat']},0</coordinates></Point>
            </Placemark>\n";
        }


        foreach($pois as $p){
            $name = htmlspecialchars($p['name']);
            $cat  = strtolower($p['category'] ?? 'generic');
            $placemarks .= "<Placemark><name><![CDATA[{$name}]]></name><description>{$desc}</description><styleUrl>#poi_{$cat}</styleUrl><Point><coordinates>{$p['lng']},{$p['lat']},0</coordinates></Point></Placemark>\n";
        }

        foreach($routes as $r){
            $coordsStr = implode(' ',array_map(fn($c)=>"{$c[1]},{$c[0]},0",$r['coords']));
            $cat = strtolower($r['category']);
            $placemarks .= "<Placemark><name><![CDATA[Direction from {$r['from']} to {$r['to']}]]></name><styleUrl>#route_{$cat}</styleUrl><LineString><tessellate>1</tessellate><coordinates>{$coordsStr}</coordinates></LineString></Placemark>\n";
        }

        return <<<KML
<?xml version="1.0" encoding="UTF-8"?>
<kml xmlns="http://www.opengis.net/kml/2.2">
<Document>
  <name>{$business} Service Map</name>
  {$stylesXml}
  {$polygon}
  {$businessPin}
  {$placemarks}
</Document>
</kml>
KML;
    }
}
