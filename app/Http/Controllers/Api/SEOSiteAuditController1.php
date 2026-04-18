<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
    /**
 *
 * @return \Illuminate\Http\JsonResponse
 */

class SEOSiteAuditController extends Controller
{
    
//     ======= Site Audit ===========

    // All Audits
    public function projectsAndPagesCount(Request $request)
{  dd($data);
    $data = [
        'projects' => [
            'current' => 10,
            'max'     => 100,
        ],
        'pages'    => [
            'current' => 30,
            'max'     => 10000000,
        ],
    ];

  

    return response()->json([
        'message' => 'SEO projects and pages count',
        'data'    => $data,
    ]);
}

public function auditedSites(Request $request)

//$datttt=$request->sd
{
    $data = [
        [
            'id'             => 1,
            'name'           => 'allcitycloset.com',
            'favicon'        => 'https://t1.gstatic.com/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&url=https:allcitycloset.com&size=64',
            'lastCrawl'      => '21 hours ago',
            'siteHealth'     => ['current' => 913, 'total' => 1000],
            'crawledPages'   => ['current' => 33,  'total' => 33],
            'indexablePages' => ['current' => 0,   'total' => 43],
            'coreWebVitals'  => 'No data',
        ],
    ];

    return response()->json([
        'message' => 'Audited sites list',
        'data'    => $data,
    ]);
}

    // ------------ Page Explorer -------------
    public function pageExplorer(Request $request)
    {
        $data = [
            [
                'page'            => 'allcitycloset.com/',
                'depth'           => 0,
                'importance'      => 100,
                'pageHealth'      => 91,
                'https'           => 'Yes',
                'status'          => '200',
                'title'           => 'Custom Closets and Storage Solutions | All City Closet',
                'metaDescription' => 'All City Closet: Transform your space with custom closet solutions. Enjoy free consultations and estimates for your dream storage today!',
                'h1'              => 'All City Closet Co.is a builder of custom closets, pantries, offices, and garage cabinets.',
                'pageType'        => 'Home Page',
                'indexable'       => 'No',
                'inXmlSitemap'    => 'No',
                'linked'          => 'Yes',
                'incomingLinks'   => '8',
                'hreflang'        => null,
                'schemaTypes'     => 'ImageObject,ImageObject,ImageObject,LocalBusiness,Person,WebSite,WebPage,Person,Article,Rating,Rating',
            ],
            [
                'page'            => '/metform-form/new-form/',
                'depth'           => null,
                'importance'      => 23,
                'pageHealth'      => 88.6,
                'https'           => 'Yes',
                'status'          => '200',
                'title'           => 'Book Your Closet Improvement Today with All City Closet!',
                'metaDescription' => 'All City Closet: Request closet organization services easily! Fill out the form and click \'Book Now!\' for a tailored solution today.',
                'h1'              => null,
                'pageType'        => 'Contact Support Page',
                'indexable'       => 'No',
                'inXmlSitemap'    => 'No',
                'linked'          => 'No',
                'incomingLinks'   => '0',
                'hreflang'        => null,
                'schemaTypes'     => 'LocalBusiness',
            ],
            [
                'page'            => '/metform-form/new-more/',
                'depth'           => null,
                'importance'      => 23,
                'pageHealth'      => 88.7,
                'https'           => 'Yes',
                'status'          => '200',
                'title'           => 'Subscribe for Exclusive Updates from All City Closet',
                'metaDescription' => 'All City Closet: Subscribe for exclusive updates and offers on stylish clothing storage solutions. Join our community today for the latest trends!',
                'h1'              => null,
                'pageType'        => 'Landing Page',
                'indexable'       => 'No',
                'inXmlSitemap'    => 'No',
                'linked'          => 'No',
                'incomingLinks'   => '0',
                'hreflang'        => null,
                'schemaTypes'     => 'LocalBusiness',
            ],
            [
                'page'            => '/elementskit-content/dynamic-content-megamenu-menuitem378/',
                'depth'           => null,
                'importance'      => 23,
                'pageHealth'      => 90,
                'https'           => 'Yes',
                'status'          => '200',
                'title'           => 'All City Closet: Closet Solutions in Washington Cities',
                'metaDescription' => 'All City Closet: Discover closet organization services in various Washington cities. Explore tailored solutions for your space today!',
                'h1'              => null,
                'pageType'        => 'Category Page',
                'indexable'       => 'No',
                'inXmlSitemap'    => 'No',
                'linked'          => 'No',
                'incomingLinks'   => '0',
                'hreflang'        => null,
                'schemaTypes'     => 'LocalBusiness',
            ],
            [
                'page'            => '/hello-world/',
                'depth'           => null,
                'importance'      => 0,
                'pageHealth'      => 92,
                'https'           => 'Yes',
                'status'          => '200',
                'title'           => 'All City Closet: Custom Closet Solutions for Your Home',
                'metaDescription' => 'All City Closet: Discover custom closet solutions to enhance your space. Contact us today for expert organization and exceptional service!',
                'h1'              => 'Welcome to the World of Custom Closets at All City Closet!',
                'pageType'        => 'Home Page',
                'indexable'       => 'No',
                'inXmlSitemap'    => 'No',
                'linked'          => 'Yes',
                'incomingLinks'   => '2',
                'hreflang'        => null,
                'schemaTypes'     => 'ImageObject,ImageObject,ImageObject,ImageObject,ImageObject,ImageObject,LocalBusiness,Person,WebSite,WebPage,Person,BlogPosting',
            ],
        ];

        return response()->json([
            'message' => 'List of Page Explorer entries',
            'data'    => $data,
        ], 200);
    }

    // --------------- Live Monitoring -----------------
    public function liveMonitoring(Request $request)
    {
        $data = [
            [
                'id'       => 1,
                'type'     => 'warning',
                'message'  => 'Page sitemap containment changed',
                'detected' => '2025-06-27',
                'affected' => 1,
                'reverted' => null,
            ],
            [
                'id'       => 2,
                'type'     => 'warning',
                'message'  => 'Page meta description changed',
                'detected' => '2025-06-27',
                'affected' => 1,
                'reverted' => null,
            ],
            [
                'id'       => 3,
                'type'     => 'warning',
                'message'  => 'Page title changed',
                'detected' => '2025-06-27',
                'affected' => 1,
                'reverted' => null,
            ],
            [
                'id'       => 4,
                'type'     => 'warning',
                'message'  => 'Page sitemap containment changed',
                'detected' => '2025-06-24',
                'affected' => 5,
                'reverted' => null,
            ],
            [
                'id'       => 5,
                'type'     => 'warning',
                'message'  => 'Page H1 heading changed',
                'detected' => '2025-06-23',
                'affected' => 13,
                'reverted' => null,
            ],
            [
                'id'       => 6,
                'type'     => 'warning',
                'message'  => 'Page twitter meta changed',
                'detected' => '2025-06-23',
                'affected' => 23,
                'reverted' => null,
            ],
            [
                'id'       => 7,
                'type'     => 'warning',
                'message'  => 'Page og meta changed',
                'detected' => '2025-06-23',
                'affected' => 25,
                'reverted' => null,
            ],
            [
                'id'       => 8,
                'type'     => 'warning',
                'message'  => 'Page H1 heading changed',
                'detected' => '2025-06-16',
                'affected' => 5,
                'reverted' => null,
            ],
            [
                'id'       => 9,
                'type'     => 'warning',
                'message'  => 'Page twitter meta changed',
                'detected' => '2025-06-16',
                'affected' => 16,
                'reverted' => null,
            ],
            [
                'id'       => 10,
                'type'     => 'warning',
                'message'  => 'Page og meta changed',
                'detected' => '2025-06-16',
                'affected' => 18,
                'reverted' => null,
            ],
        ];

        return response()->json([
            'message' => 'List of live monitored data',
            'data'    => $data,
        ], 200);
    }

    // -------------- Email Alerts -----------------
    public function emailAlerts(Request $request)
    {
        $data = [
            'activeCount'       => 23,
            'totalCount'        => 75,
            'statusMessage'     => 'Email alerts are being sent daily',
            'notificationCards' => [
                [
                    'title'       => 'Issues Overview Report',
                    'description' => 'The total number of newly discovered issues across the entire audited website.',
                    'icon'        => 'file-lines',
                    'enabled'     => false,
                    'recipients'  => ['type' => 'none'],
                ],
                [
                    'title'       => 'First Site Audit is Complete',
                    'description' => 'Receive an email notification when the first audit of any new website is ready.',
                    'icon'        => 'chart-bar',
                    'enabled'     => true,
                    'recipients'  => ['type' => 'avatar', 'initials' => 'CE'],
                ],
                [
                    'title'       => 'Individual alert for each issue',
                    'description' => 'Receive individual emails for each new issue discovered on the audited website.',
                    'icon'        => 'chart-bar',
                    'enabled'     => false,
                    'recipients'  => ['type' => 'mixed'],
                    'issues'      => [
                        [
                            'name'       => 'H1 tag missing or empty',
                            'enabled'    => true,
                            'recipients' => ['type' => 'none'],
                        ],
                        [
                            'name'       => 'H2 tag missing or empty',
                            'enabled'    => false,
                            'recipients' => ['type' => 'none'],
                        ],
                        [
                            'name'       => 'Title tag missing or empty',
                            'enabled'    => true,
                            'recipients' => ['type' => 'none'],
                        ],
                    ],
                ],
            ],
        ];

        return response()->json([
            'message' => 'Email alerts',
            'data'    => $data,
        ], 200);
    }

    // ------------ Domain Level -------------
    public function domainLevel(Request $request)
    {
        $payload = [
            'domainData' => [
                'icon'         => 'https://dashboard.myaio.com/icons/indexability.svg',
                'title'        => 'Domain',
                'canonicalUrl' => 'https://allcitycloset.com',
                'httpsStatus'  => [
                    'available' => true,
                    'text'      => 'Available',
                ],
            ],

            'sitemapData' => [
                'title'      => 'XML Sitemaps',
                'actionText' => 'View XML Sitemaps',
                'iconBg'     => 'rgba(31, 172, 71, 0.1)',
                'iconColor'  => 'rgb(31, 172, 71)',
                'stats'      => [
                    ['label' => 'Sitemap Indexes', 'value' => '0'],
                    ['label' => 'Sitemaps',         'value' => '1'],
                    ['label' => 'Sitemap URLs',     'value' => '0'],
                ],
            ],

            'robotsData' => [
                'title'            => 'Robots.txt',
                'actionText'       => 'View Robots.txt',
                'iconBg'           => 'rgba(127, 84, 173, 0.1)',
                'iconColor'        => 'rgb(127, 84, 173)',
                'canonicalUrl'     => 'https://allcitycloset.com/robots.txt',
                'sitemapReference' => 'https://allcitycloset.com/sitemap_index.xml',
            ],

            'cruxData' => [
                'icon'          => 'https://dashboard.myaio.com/icons/content-icon.svg',
                'title'         => 'Chrome User Experience Report',
                'noDataMessage' => 'No CRUX data from Google at this time due to insufficient traffic',
            ],

            'domainIssues' => [
                [
                    'id'          => 1,
                    'category'    => 'Sitemap XML',
                    'description' => 'Domain contains inaccessible sitemaps',
                    'count'       => 70,
                    'iconBg'      => 'rgba(244, 67, 67, 0.1)',
                    'iconColor'   => 'rgb(244, 67, 67)',
                    'severity'    => 'error',
                ],
                [
                    'id'          => 2,
                    'category'    => 'Robots TXT',
                    'description' => 'Robots.txt references inaccessible sitemaps',
                    'count'       => 20,
                    'iconBg'      => 'rgba(244, 67, 67, 0.1)',
                    'iconColor'   => 'rgb(244, 67, 67)',
                    'severity'    => 'error',
                ],
                [
                    'id'          => 3,
                    'category'    => 'Domain',
                    'description' => 'Content Security Policy is missing',
                    'count'       => 10,
                    'iconBg'      => 'rgba(244, 67, 67, 0.1)',
                    'iconColor'   => 'rgb(244, 67, 67)',
                    'severity'    => 'error',
                ],
            ],

            'compliantIssues' => [
                [
                    'id'       => 1,
                    'category' => 'Psi Issues',
                    'iconBg'   => 'rgba(31, 172, 71, 0.1)',
                    'iconColor'=> 'rgb(31, 172, 71)',
                    'severity' => 'success',
                ],
            ],
        ];

        return response()->json([
            'message' => 'Domain audit data',
            'data'    => $payload,
        ], 200);
    }

}
