<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthorityBuildingController extends Controller
{
    // PR Distribution
    public function prDistribution(Request $request)
    {
        $data = [
            [
                'id'             => 1,
                'targetPage'     => 'https://speedygarageservices.com/',
                'targetKeywords' => 'garage door repair, garage door repair in ma, garage door repair in boston',
                'status'         => 'published',
            ],
            [
                'id'             => 2,
                'targetPage'     => 'https://example-plumbing.com/services',
                'targetKeywords' => 'plumbing services, emergency plumber, pipe repair',
                'status'         => 'draft',
            ],
        ];

        return response()->json([
            'message' => 'Pr Distribution',
            'data'    => $data,
        ]);
    }

    // Cloud Stacks
    public function cloudStacks(Request $request)
    {

        $data = [
            [
                'targetPage'     => 'https://speedygarageservices.com/',
                'targetKeyword'  => 'test',
                'status'         => 'Active',
            ],
            [
                'targetPage'     => 'https://example.com/page1',
                'targetKeyword'  => 'SEO optimization',
                'status'         => 'Pending',
            ],
        ];
        return response()->json([
            'message' => 'Cloud stacks',
            'data'    => $data,
        ]);
    }

    // Quest LLM Visibility
    public function questLlmVisibility(Request $request)
    {
        $data = [
            [
                'id'      => 1,
                'query'   => 'best running shoes 2025',
                'status'  => 'Completed',
                'results' => 42,
                'date'    => '2025-06-10',
            ],
            [
                'id'      => 2,
                'query'   => 'how to fix a leaky faucet',
                'status'  => 'Completed',
                'results' => 27,
                'date'    => '2025-06-08',
            ],
            [
                'id'      => 3,
                'query'   => 'top 10 javascript frameworks',
                'status'  => 'In Progress',
                'results' => 0,
                'date'    => '2025-06-12',
            ],
            [
                'id'      => 4,
                'query'   => 'vegan meal prep recipes',
                'status'  => 'Failed',
                'results' => 0,
                'date'    => '2025-06-05',
            ],
        ];

        return response()->json([
            'message' => 'Seed queries retrieved successfully',
            'data'    => $data,
        ], 200);
    }

    // Indexer
    public function indexer(Request $request)
    {
        $batches = [
            [
                'id'                => 1,
                'status'            => 'Submitted',
                'batch'             => 'abc',
                'indexedLinks'      => 0,
                'submittedLinks'    => 1,
                'submittedOn'       => 'Jul 02, 2025',
                'indexedPercentage' => 0,
                'urls'              => [
                    [
                        'id'     => 1,
                        'url'    => 'https://example.com/abc/page-1',
                        'status' => 'Submitted',
                    ],
                ],
            ],
        ];

        return response()->json([
            'message' => 'List of indexing batches',
            'data'    => ['batches' => $batches],
        ], 200);
    }

    // Templates
    public function templates(Request $request)
    {
        $templates = [
            [
                'id'        => 1,
                'title'     => "Interested in affiliate partnership? Let's discuss.",
                'subject'   => "Partnership Opportunity",
                'content'   => "<p>Hello {{ first_name }}</p>\n<p>I came across your website and noticed that you have a strong following in the {{ website_url }} Industry.</p>\n<p>We would like you to promote one of our top selling products which will be a good fit for your audience. We will give you access to our exclusive deals and promotions.</p>\n<p>We offer a good commission rate and cookie duration.</p>\n<p>We would like to discuss this further with you.</p>\n<p>Looking forward to hear back from you.</p>\n<p>Regards,<br>{{ contact_title }}</p>",
                'tag'       => "#Affiliate Partnership",
                'createdAt' => "2024-01-15T00:00:00.000Z",
            ],
            [
                'id'        => 2,
                'title'     => "Please remove my link from your site.",
                'subject'   => "Link Removal Request",
                'content'   => "<p>Hi {{ first_name }},<br>Hope you are doing well!!<br>I'm working on cleaning my website, and I need your help in removing some of our links from your site. I'm trying to eliminate as many links as possible.</p>\n<p>I found that my website is linked with one / some of your page/s.</p>\n<p>Here's the page on your site with our link: {{ website_url }}</p>\n<p>Whether it is dofollow or nofollow, the link needs to be actually removed, rather than just disavowed.</p>\n<p>Please send me a quick note once you remove the link.</p>\n<p>Regards,<br>{{ contact_title }}</p>",
                'tag'       => "#Link Removal",
                'createdAt' => "2024-01-12T00:00:00.000Z",
            ],
            [
                'id'        => 3,
                'title'     => "Found broken link on your website! Let's fix it.",
                'subject'   => "Broken Link Found",
                'content'   => "<p>Hi {{ first_name }},<br>I noticed you had a lot of helpful resources on {{ website_url }}, but you have a few broken links. I thought you would like to know given the level of detail of your current page.</p>\n<p>I also wanted to pass along this updated resource I created.</p>\n<p>Looking forward to hearing your thoughts!</p>\n<p>Regards,<br>{{ contact_title }}</p>",
                'tag'       => "#Broken Link Building",
                'createdAt' => "2024-01-10T00:00:00.000Z",
            ],
        ];

        return response()->json([
            'message' => 'List of email templates',
            'data'    => ['templates' => $templates],
        ], 200);
    }
}
