<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TopicalSeoMetatagsGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Auth;

class SeoMetatagsController extends Controller
{
    protected $metatagsService;

    public function __construct(TopicalSeoMetatagsGeneratorService $metatagsService)
    {
        $this->metatagsService = $metatagsService;
    }

    /**
     * Generate single SEO metatags
     */
    public function generateSingle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page_url' => 'required|url|max:500',
            'title' => 'required|string|max:500',
            'target_keywords' => 'required|string|max:1000',
           
            // Business data fields
            // 'phone' => 'nullable|string|max:50',
            // 'business_name' => 'nullable|string|max:255',
            // 'address' => 'nullable|string|max:500',
            // 'services_offered' => 'nullable|string|max:1000',
            // 'target_services' => 'nullable|array',
            // 'target_services.*' => 'string|max:255',
            // 'total_services' => 'nullable|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Prepare business data
            $businessData = [
                'phone' => $request->phone,
                'business_name' => $request->business_name,
                'address' => $request->address,
                'offered_services' => $request->offered_services,
                // 'targeted_services' => $request->targeted_services ?? [],
                // 'total_services' => $request->total_services ?? (is_array($request->targeted_services) ? count($request->targeted_services) : 0)
            ];

            $metatags = $this->metatagsService->generateSeoMetatags(
                $request->page_url,
                $request->title,
                $request->target_keywords,
                $request->count ?? 12,
                $businessData
            );

            return response()->json([
                'success' => true,
                'data' => $metatags,
                'count' => count($metatags)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate metatags',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate bulk SEO metatags from CSV
     */
    public function generateBulk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
            // Business data fields for bulk processing
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('csv_file');
            $csvData = array_map('str_getcsv', file($file->getRealPath()));

            // Prepare business data for bulk processing
            // $targetServices = [];
            // if ($request->target_services) {
            //     $targetServices = json_decode($request->target_services, true) ?? [];
            // }
            
            $businessData = [
                'phone' => $request->phone,
                'business_name' => $request->business_name,
                'address' => $request->address,
                // 'offered_services' => $request->services_offered,
                // 'targeted_services' => $targetServices,
                // 'total_services' => $request->total_services ?? count($targetServices)
            ];

            $responseData = $this->metatagsService->generateBulkMetatags(
                $csvData,
                $businessData
            );

            // Store in database - responseData is directly the array of results
            if (is_array($responseData) && count($responseData) > 0) {
                $batchId = Str::uuid();
                $userId = Auth::id();
                
                foreach ($responseData as $result) {
                    foreach ($result['metatags'] as $metatag) {
                        DB::table('seo_metatags')->insert([
                            'user_id' => $userId,
                            'page_url' => $metatag['url'] ?? null,
                            'title' => $metatag['title'],
                            'description' => $metatag['description'],
                            'keywords' => $result['keywords'] ?? null,
                            'meta_code' => $metatag['code'],
                            'title_length' => $metatag['title_length'],
                            'description_length' => $metatag['description_length'],
                            'type' => 'bulk',
                            'batch_id' => $batchId,
                            'original_title' => $result['original_title'] ?? $result['title'],
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                }
            }
            
            return response()->json([
                'success' => true,
                'data' => $responseData ?? [],
                'processed_rows' => count($responseData ?? [])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process bulk metatags',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export metatags to Excel
     */
    public function exportExcel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'metatags' => 'required|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $metatags = $request->metatags;
            
            $data = $this->metatagsService->exportToExcel($metatags, '');
            
            $filename = 'seo_metatags_' . date('Y-m-d_H-i-s') . '.csv';

            return response()->streamDownload(function() use ($data) {
                $handle = fopen('php://output', 'w');
                
                // Add BOM for UTF-8
                fwrite($handle, "\xEF\xBB\xBF");
                
                foreach ($data as $row) {
                    fputcsv($handle, $row);
                }
                
                fclose($handle);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Pragma' => 'public',
                'Expires' => '0'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export metatags',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download CSV template
     */
    public function downloadTemplate()
    {
        $filename = 'seo_metatags_template.csv';
        
        return response()->streamDownload(function() {
            $handle = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($handle, "\xEF\xBB\xBF");
            
            // Header row
            fputcsv($handle, ['Title', 'Keywords', 'Page Url']);
            
            // Sample data
            fputcsv($handle, [
                'Sample Title for SEO',
                'keyword1, keyword2, keyword3',
                'https://example.com'
            ]);
            
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Pragma' => 'public',
            'Expires' => '0'
        ]);
    }

    /**
     * Get stored metatags
     */
    public function getStoredMetatags(Request $request)
    {
        try {
            $userId = Auth::id();
            
            $metatags = DB::table('seo_metatags')
                ->where('user_id', $userId)
                ->where('type', 'bulk')
                ->orderBy('created_at', 'desc')
                ->limit(100)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $metatags
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load stored metatags: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a metatag
     */
    public function deleteMetatag($id)
    {
        try {
            $userId = Auth::id();
            
            $deleted = DB::table('seo_metatags')
                ->where('id', $id)
                ->where('user_id', $userId)
                ->delete();

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Metatag deleted successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Metatag not found or access denied'
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete metatag: ' . $e->getMessage()
            ], 500);
        }
    }

}
