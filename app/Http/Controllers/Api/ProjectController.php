<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\CalculateSEOScoreJob;
use App\Models\Business;
use App\Models\Project;
use App\Models\User;
use App\Models\ProjectAuthorship;
use App\Models\ProjectCrawlSetting;
use App\Models\ProjectSetting;
use App\Models\ProjectSocialProfile;
use App\Models\SeoScore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProjectController extends Controller
{
    public function store(Request $request)
    {
        try {

            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'message' => 'User not authenticated',
                    'errors'  => ['auth' => ['User must be authenticated']],
                ], 401);
            }
            $userId = $user->id;

            $validated = $request->validate([
                'url'          => 'required|url',
                'project_type' => 'required|in:script,wordpress plugin,shopify plugin',
            ]);

            $host = parse_url($validated['url'], PHP_URL_HOST);

            if (! $host) {
                return response()->json([
                    'message' => 'Invalid URL provided',
                    'errors'  => ['url' => ['Unable to extract domain from URL']],
                ], 422);
            }

            $domain = preg_replace('/^www\./', '', $host);

            // Verify domain exists using Domainr API
            $domainVerification = $this->verifyDomainExists($domain);
            if (! $domainVerification['success']) {
                return response()->json([
                    'message' => $domainVerification['message'],
                    'errors'  => ['url' => [$domainVerification['message']]],
                ], 422);
            }

            $parts = explode('.', $domain);
            $name  = count($parts) > 2 ? $parts[count($parts) - 2] : $parts[0];

            if (Project::where('name', $name)->where('user_id', $userId)->exists()) {
                return response()->json([
                    'message' => 'Project already exists with this name.',
                    'errors'  => ['name' => ['The name has already been taken.']],
                ], 422);
            }

            DB::beginTransaction();

            $project = Project::create([
                'name'           => $name,
                'url'            => $validated['url'],
                'website_id'     => Str::uuid(),
                'status'         => 'deactive',
                'project_type'   => $validated['project_type'],
                'user_id'        => $userId,
                'project_status' => 'active',
            ]);

            // Handle crawl settings if provided
            if ($request->has('crawl_settings')) {
                $crawlSettings = $request->input('crawl_settings');

                // Validate crawl settings
                if (isset($crawlSettings['crawl_frequency']) &&
                    ! ProjectCrawlSetting::isValidCrawlFrequency($crawlSettings['crawl_frequency'])) {
                    DB::rollBack(); // ADDED: Rollback on validation error
                    return response()->json([
                        'message' => 'Invalid crawl frequency.',
                        'errors'  => ['crawl_frequency' => ['Invalid crawl frequency value.']],
                    ], 422);
                }

                if (isset($crawlSettings['user_agent']) &&
                    ! ProjectCrawlSetting::isValidUserAgent($crawlSettings['user_agent'])) {
                    DB::rollBack(); // ADDED: Rollback on validation error
                    return response()->json([
                        'message' => 'Invalid user agent.',
                        'errors'  => ['user_agent' => ['Invalid user agent value.']],
                    ], 422);
                }

                $crawlData = [
                    'project_id'      => $project->id,
                    'pages_to_crawl'  => $crawlSettings['pages_to_crawl'] ?? null,
                    'crawl_frequency' => $crawlSettings['crawl_frequency'] ?? null,
                    'js_rendering'    => $crawlSettings['js_rendering'] ?? false,
                    'user_agent'      => $crawlSettings['user_agent'] ?? null,
                    'crawl_criteria'  => $crawlSettings['crawl_criteria'] ?? true,
                    'crawl_speed'     => $crawlSettings['crawl_speed'] ?? null,
                    'url_exclusions'  => $crawlSettings['url_exclusions'] ?? [],
                ];

                ProjectCrawlSetting::create($crawlData);
            }

            DB::commit();

            if ($project->project_type === 'script') {
                return response()->json([
                    'message'    => 'Project registered successfully.',
                    'website_id' => $project->website_id,
                    'project_id' => $project->id,
                    'script'     => "<script async src=\"https://yourdomain.com/tracker.js?id={$project->website_id}\"></script>",
                ], 201);
            } else {
                return response()->json([
                    'message'    => 'Project registered successfully.',
                    'project_id' => $project->id,
                    'website_id' => $project->website_id,
                ], 201);
            }

        } catch (ValidationException $e) {
            DB::rollBack(); // ADDED: Rollback on validation exception
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();                                             // ADDED: Rollback on any exception
            Log::error('Project creation failed: ' . $e->getMessage()); // ADDED: Log the error
            return response()->json([
                'message' => 'An error occurred while creating the project',
                'errors'  => ['general' => ['Failed to create project. Please try again.']],
            ], 500);
        }
    }

    public function status($website_id)
    {
        $project = \App\Models\Project::where('website_id', $website_id)->first();

        if (! $project) {
            return response()->json([
                'message' => 'Project not found.',
            ], 404);
        }

        return response()->json([
            'website_id'   => $project->website_id,
            'status'       => $project->status,
            'project_type' => $project->project_type,
            'name'         => $project->name,
            'url'          => $project->url,
        ], 200);
    }

    public function checkStatus(Request $request)
    {
        try {
            $validated = $request->validate([
                'website_id' => 'required|uuid',
                'url'        => 'required|url',
                'status'     => 'required|in:active,deactive',
                'last_step'  => 'required|integer',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Missing or invalid parameters.',
                'errors'  => $e->errors(),
            ], 422);
        }

        $project = \App\Models\Project::where('website_id', $validated['website_id'])
            ->where('url', $validated['url'])
            ->first();

        if (!$project) {
            return response()->json([
                'message' => 'Invalid project ID OR URL.',
            ], 404);
        }

        $project->status = $validated['status']; // Store "Active" or "Deactive"
        $project->save();

        $user = User::find($project->user_id);
        if ($user) {
            $user->last_step = $validated['last_step'];
            $user->save();
        }

        if($user){
            $user->refresh();
        }

        return response()->json([
            'project_id'   => $project->website_id,
            'status'       => $project->status,
            'project_type' => $project->project_type,
            'name'         => $project->name,
            'url'          => $project->url,
            'last_step'    => $user ? $user->last_step : 0,
        ], 200);
    }

/**
 * Get all projects for modal (both active and inactive).
 */
    public function getAllProjects(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated',
            ], 401);
        }

        $userId = $user->id;

        $projects = Project::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Projects retrieved successfully',
            'data'    => $projects,
            'total'   => $projects->count(),
        ], 200);
    }

/**
 * Get only active projects for dashboard display.
 */
public function getActiveProjects(Request $request): JsonResponse
{
    $user = Auth::user();
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not authenticated',
        ], 401);
    }
    
    // $projects = Project::where('user_id', $user->id)
    //     ->where('project_status', 'active')
    //     ->with(['seoScores' => function ($query) {
    //         $query->whereNotIn('status', ['processing', 'pending'])
    //             ->orderBy('created_at', 'desc')
    //             ->limit(1);
    //     }])
    //     ->orderBy('created_at', 'desc')
    //     ->get();

    $projects = Project::where('user_id', $user->id)
    ->where('project_status', 'active')
    ->with(['seoScores' => function ($query) {
        $query->orderBy('created_at', 'desc')
            ->limit(1);
    }])
    ->orderBy('created_at', 'desc')
    ->get();

    // Transform projects to include SEO data
    $projectsWithSeoData = $projects->map(function ($project) use ($user) {
        // Get latest SEO score from eager loaded relationship
        $latestScore = $project->seoScores->first();
        
        // Check cache for potentially more recent data
        $cacheKey = "seo_score_result_{$project->id}_{$user->id}";
        $cachedResult = cache()->get($cacheKey);
        
        $seoData = null;
        if ($cachedResult && !isset($cachedResult['error'])) {
            $seoData = $cachedResult;
        } elseif ($latestScore) {
            $seoData = [
                'site_score' => $latestScore->site_score,
                'total_pages_found' => $latestScore->total_pages_found,
                'pages_successfully_analyzed' => $latestScore->pages_successfully_analyzed,
                'pages_failed' => $latestScore->pages_failed,
                'healthy_pages' => $latestScore->healthy_pages,
                'pages_with_issues' => $latestScore->pages_with_issues,
                'fixed_issues' => $latestScore->fixed_issues ?? 0,
                'time_saved_minutes' => $latestScore->time_saved_minutes ?? 0,
                'status' => $latestScore->status,
                'created_at' => $latestScore->created_at,
            ];
        }
        
        // Calculate last analysis date
        $lastAnalysisDate = null;
        if ($seoData && isset($seoData['created_at'])) {
            $lastAnalysisDate = is_string($seoData['created_at'])
                ? \Carbon\Carbon::parse($seoData['created_at'])
                : $seoData['created_at'];
        }
        
        // Get project array and remove the eager loaded relationship
        $projectArray = $project->toArray();
        unset($projectArray['seo_scores']);
        
        // Add SEO data to project
        $projectArray['seo_data'] = [
            'my_aio_pixel' => 'Installed',
            'my_aio_seo' => ($seoData && $seoData['site_score'] > 0) ? 'Engaged' : 'Not Engaged',
            'my_aio_score' => $seoData['site_score'] ?? 0,
            'fixed_issues' => $seoData['fixed_issues'] ?? 0,
            'total_pages_found' => $seoData['total_pages_found'] ?? 0,
            'healthy_pages' => $seoData['healthy_pages'] ?? 0,
            'time_saved' => ($seoData && isset($seoData['time_saved_minutes']) && $seoData['time_saved_minutes'] > 0)
                ? "{$seoData['time_saved_minutes']} Minutes"
                : '-',
            'pages_with_issues' => $seoData['pages_with_issues'] ?? 0,
            'last_analysis' => $lastAnalysisDate ? $lastAnalysisDate->format('M d, Y') : 'N/A',
        ];
        
        return $projectArray;
    });

    return response()->json([
        'success' => true,
        'message' => 'Active projects retrieved successfully',
        'data' => $projectsWithSeoData,
        'total' => $projectsWithSeoData->count(),
    ], 200);
}

/**
 * Activate a project (add to dashboard).
 */
    public function activateProject(Request $request, $id): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated',
            ], 401);
        }
        $project = Project::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (! $project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found',
            ], 404);
        }

        $project->project_status = 'active';
        $project->save();

        return response()->json([
            'success' => true,
            'message' => 'Project activated successfully',
            'data'    => $project,
        ], 200);
    }

/**
 * Deactivate a project (remove from dashboard but keep in system).
 */
    public function deactivateProject(Request $request, $id): JsonResponse
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated',
            ], 401);
        }
        $project = Project::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (! $project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found',
            ], 404);
        }

        $project->project_status = 'deactive';
        $project->save();

        return response()->json([
            'success' => true,
            'message' => 'Project deactivated successfully',
            'data'    => $project,
        ], 200);
    }

// ========== Step 2

    public function saveProjectConfiguration(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'project_id'                   => 'required|integer|exists:projects,id',
                // Business Information
                'business_name'                => 'required|string|max:255',
                'business_description'         => 'nullable|string',
                'business_language'            => 'nullable|string|max:50',
                'vat_id'                       => 'nullable|integer',
                'tax_id'                       => 'nullable|integer',
                'employee_count'               => 'nullable|integer|min:0',
                // project Settings
                'gsc_property'                 => 'nullable|string|max:255',
                'google_business'              => 'nullable|string|max:255',
                'project_business_description' => 'nullable|string',
                'language'                     => 'nullable|string|max:50',
                'ai_model'                     => 'nullable|string|max:50',
                // Social Profiles
                'social_profiles'              => 'nullable|array',
                'social_profiles.*.platform'   => 'required_with:social_profiles|string|in:' . implode(',', array_keys(ProjectSocialProfile::PLATFORMS)),
                'social_profiles.*.url'        => 'required_with:social_profiles|url',
                // Authorship
                'authorship_first_name'        => 'nullable|string|max:100',
                'authorship_last_name'         => 'nullable|string|max:100',
            ]);

            DB::beginTransaction();

            // Get the project
            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }
            $userId = $user->id;

            $project = Project::where('id', $validated['project_id'])
                ->where('user_id', $userId)
                ->first();

            if (! $project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            // Create or update business with project_id
            $business = Business::updateOrCreate(
                [
                    'project_id' => $project->id, // Changed from name/user_id to project_id
                ],
                [
                    'name'           => $validated['business_name'],
                    'user_id'        => $userId,
                    'description'    => $validated['business_description'] ?? null,
                    'language'       => $validated['business_language'] ?? null,
                    'vat_id'         => $validated['vat_id'] ?? null,
                    'tax_id'         => $validated['tax_id'] ?? null,
                    'employee_count' => $validated['employee_count'] ?? null,
                ]
            );

            // Create or update project settings
            $settings = ProjectSetting::updateOrCreate(
                ['project_id' => $project->id],
                [
                    'gsc_property'         => $validated['gsc_property'] ?? null,
                    'google_business'      => $validated['google_business'] ?? null,
                    'business_description' => $validated['project_business_description'] ?? null,
                    'language'             => $validated['language'] ?? null,
                    'ai_model'             => $validated['ai_model'] ?? null,
                ]
            );

            // Handle social profiles
            if (! empty($validated['social_profiles'])) {
                // Delete existing social profiles
                ProjectSocialProfile::where('project_id', $project->id)->delete();

                // Insert new social profiles
                foreach ($validated['social_profiles'] as $profile) {
                    ProjectSocialProfile::create([
                        'project_id' => $project->id, // CHANGED: Key from project_id to project_id, variable from $website to $project
                        'platform'   => $profile['platform'],
                        'url'        => $profile['url'],
                    ]);
                }
            }

            // Handle authorship
            if (! empty($validated['authorship_first_name']) || ! empty($validated['authorship_last_name'])) {
                ProjectAuthorship::updateOrCreate(
                    ['project_id' => $project->id],
                    [
                        'first_name' => $validated['authorship_first_name'] ?? '',
                        'last_name'  => $validated['authorship_last_name'] ?? '',
                    ]
                );
            }

            DB::commit();

            // Load all relationships
            $project->load(['business', 'settings', 'socialProfiles', 'authorship']);

            return response()->json([
                'success' => true,
                'message' => 'Project configuration saved successfully',
                'data'    => $project,
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving project configuration',
                'errors'  => ['general' => [$e->getMessage()]],
            ], 500);
        }
    }

    public function updateProjectConfiguration(Request $request, $id): JsonResponse
    {
        try {
            $validated = $request->validate([
                // Business Information
                'business_name'                => 'sometimes|string|max:255',
                'business_description'         => 'nullable|string',
                'business_language'            => 'nullable|string|max:50',
                'vat_id'                       => 'nullable|integer',
                'tax_id'                       => 'nullable|integer',
                'employee_count'               => 'nullable|integer|min:0',
                // Project Settings
                'gsc_property'                 => 'sometimes|nullable|string|max:255',
                'google_business'              => 'sometimes|nullable|string|max:255',
                'project_business_description' => 'sometimes|nullable|string',
                'language'                     => 'sometimes|nullable|string|max:50',
                'ai_model'                     => 'sometimes|nullable|string|max:50',
                // Social Profiles
                'social_profiles'              => 'sometimes|nullable|array',
                'social_profiles.*.platform'   => 'required_with:social_profiles|string|in:' . implode(',', array_keys(ProjectSocialProfile::PLATFORMS)),
                'social_profiles.*.url'        => 'required_with:social_profiles|url',
                // Authorship
                'authorship_first_name'        => 'sometimes|nullable|string|max:100',
                'authorship_last_name'         => 'sometimes|nullable|string|max:100',
            ]);

            DB::beginTransaction();

            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }
            $userId  = $user->id;
            $project = Project::where('id', $id)
                ->where('user_id', $userId)
                ->first();

            if (! $project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            // Update business if data provided
            if (isset($validated['business_name'])) {
                $businessData = array_filter([
                    'name'           => $validated['business_name'] ?? null,
                    'description'    => $validated['business_description'] ?? null,
                    'language'       => $validated['business_language'] ?? null,
                    'vat_id'         => $validated['vat_id'] ?? null,
                    'tax_id'         => $validated['tax_id'] ?? null,
                    'employee_count' => $validated['employee_count'] ?? null,
                ], function ($value) {
                    return $value !== null;
                });

                Business::where('project_id', $project->id)->update($businessData); // Changed to use project_id
            }

            // Update project settings if data provided
            $settingsFields = ['gsc_property', 'google_business', 'project_business_description', 'language', 'ai_model'];
            $settingsData   = [];

            foreach ($settingsFields as $field) {
                if (array_key_exists($field, $validated)) {
                    $dbField                = $field === 'project_business_description' ? 'business_description' : $field;
                    $settingsData[$dbField] = $validated[$field];
                }
            }

            if (! empty($settingsData)) {
                ProjectSetting::updateOrCreate(
                    ['project_id' => $project->id],
                    $settingsData
                );
            }

            // Update social profiles if provided
            if (array_key_exists('social_profiles', $validated)) {
                ProjectSocialProfile::where('project_id', $project->id)->delete();

                if (! empty($validated['social_profiles'])) {
                    foreach ($validated['social_profiles'] as $profile) {
                        ProjectSocialProfile::create([
                            'project_id' => $project->id,
                            'platform'   => $profile['platform'],
                            'url'        => $profile['url'],
                        ]);
                    }
                }
            }

            // Update authorship if provided
            if (isset($validated['authorship_first_name']) || isset($validated['authorship_last_name'])) {
                $authorshipData = array_filter([
                    'first_name' => $validated['authorship_first_name'] ?? null,
                    'last_name'  => $validated['authorship_last_name'] ?? null,
                ], function ($value) {
                    return $value !== null;
                });

                if (! empty($authorshipData)) {
                    ProjectAuthorship::updateOrCreate(
                        ['project_id' => $project->id],
                        $authorshipData
                    );
                }
            }

            DB::commit();

            $project->load(['business', 'settings', 'socialProfiles', 'authorship']);

            return response()->json([
                'success' => true,
                'message' => 'Project configuration updated successfully',
                'data'    => $project,
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating project configuration',
                'errors'  => ['general' => [$e->getMessage()]],
            ], 500);
        }
    }

/**
 * Get website configuration including business, settings, social profiles, and authorship.
 * Returns complete configuration data for a specific website.
 */
    public function getProjectConfiguration(Request $request, $id): JsonResponse
    {
        try {
            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }
            $userId = $user->id;

            $project = Project::with(['business', 'settings', 'socialProfiles', 'authorship'])
                ->where('id', $id)
                ->where('user_id', $userId)
                ->first();

            if (! $project) {
                return response()->json([
                    'success' => false,
                    'message' => 'project not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Project configuration retrieved successfully',
                'data'    => $project,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while retrieving project configuration',
                'errors'  => ['general' => [$e->getMessage()]],
            ], 500);
        }
    }

/**
 * Get all available social platforms.
 * Returns list of supported social media platforms for frontend dropdowns.
 */
    public function getSocialPlatforms(Request $request): JsonResponse
    {
        try {
            $platforms = ProjectSocialProfile::PLATFORMS;

            $formattedPlatforms = [];
            foreach ($platforms as $key => $label) {
                $formattedPlatforms[] = [
                    'key'   => $key,
                    'label' => $label,
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Social platforms retrieved successfully',
                'data'    => $formattedPlatforms,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while retrieving social platforms',
                'errors'  => ['general' => [$e->getMessage()]],
            ], 500);
        }
    }

    /**
     * Verify if a domain exists using Domainr API
     *
     * @param string $domain
     * @return array
     */
    private function verifyDomainExists(string $domain): array
    {
        try {
            $apiKey  = config('services.domainr.api_key');
            $apiHost = config('services.domainr.api_host');

            if (! $apiKey || ! $apiHost) {
                Log::error('Domainr API credentials not configured');
                return [
                    'success' => false,
                    'message' => 'Domain verification service not configured',
                ];
            }

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL            => "https://{$apiHost}/v2/status?domain=" . urlencode($domain),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING       => "",
                CURLOPT_MAXREDIRS      => 10,
                CURLOPT_TIMEOUT        => 10, // Reduced timeout for better UX
                CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST  => "GET",
                CURLOPT_HTTPHEADER     => [
                    "x-rapidapi-host: {$apiHost}",
                    "x-rapidapi-key: {$apiKey}",
                ],
            ]);

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $err      = curl_error($curl);
            curl_close($curl);

            if ($err) {
                Log::error('Domainr API cURL error: ' . $err);
                return [
                    'success' => false,
                    'message' => 'Unable to verify domain. Please try again later.',
                ];
            }

            if ($httpCode !== 200) {
                Log::error('Domainr API HTTP error: ' . $httpCode . ' Response: ' . $response);
                return [
                    'success' => false,
                    'message' => 'Domain verification failed. Please try again.',
                ];
            }

            $data = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Domainr API JSON decode error: ' . json_last_error_msg());
                return [
                    'success' => false,
                    'message' => 'Invalid response from domain verification service',
                ];
            }

            // Check if domain exists based on Domainr response
            // Domainr returns status for domains - we need to check if it's registered
            if (isset($data['status']) && is_array($data['status']) && count($data['status']) > 0) {
                $domainStatus = $data['status'][0];

                // Check if domain is active/registered
                // Domainr uses "active" or "inactive" status
                if (isset($domainStatus['status']) &&
                    in_array($domainStatus['status'], ['active', 'registered', 'unavailable'])) {
                    return [
                        'success' => true,
                        'message' => 'Domain verified successfully',
                    ];
                }
            }

            return [
                'success' => false,
                'message' => "Invalid URL: The domain '{$domain}' does not exist or is not registered",
            ];

        } catch (\Exception $e) {
            Log::error('Domain verification exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Domain verification failed due to an error',
            ];
        }
    }

/**
 * Get SEO scores history for a project
 */
    public function getSeoScores(Request $request, $projectId): JsonResponse
    {
        try {
            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $project = Project::where('id', $projectId)
                ->where('user_id', $user->id)
                ->first();

            if (! $project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            if ($project->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'status'  => 'inactive',
                    'message' => 'Cannot retrieve SEO scores. Project is not active.',
                ], 403);
            }

            $scores = SeoScore::where('project_id', $projectId)
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return response()->json([
                'success' => true,
                'data'    => $scores,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Failed to get SEO scores: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve SEO scores',
            ], 500);
        }
    }

/**
 * Get latest SEO score for a project
 */
    public function getLatestSeoScore(Request $request, $projectId): JsonResponse
    {
        try {
            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $project = Project::where('id', $projectId)
                ->where('user_id', $user->id)
                ->first();

            if (! $project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            if ($project->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'status'  => 'inactive',
                    'message' => 'Cannot retrieve SEO score. Project is not active.',
                ], 403); // 403 Forbidden
            }

            $seoData   = null;
            $fromCache = false;

            $cacheKey     = "seo_score_result_{$projectId}_{$user->id}";
            $cachedResult = cache()->get($cacheKey);

            if ($cachedResult && ! isset($cachedResult['error'])) {
                // Use cached data
                $seoData   = $cachedResult;
                $fromCache = true;
            } else {
                // Get from database
                $latestScore = SeoScore::where('project_id', $projectId)
                    ->where('status', '!=', 'processing')
                    ->orderBy('created_at', 'desc')
                    ->first();

                if (! $latestScore) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No SEO score found for this project',
                    ], 404);
                }

                $seoData = [
                    'id'                          => $latestScore->id,
                    'site_score'                  => $latestScore->site_score,
                    'total_pages_found'           => $latestScore->total_pages_found,
                    'pages_successfully_analyzed' => $latestScore->pages_successfully_analyzed,
                    'pages_failed'                => $latestScore->pages_failed,
                    'healthy_pages'               => $latestScore->healthy_pages,
                    'pages_with_issues'           => $latestScore->pages_with_issues,
                    'fixed_issues'                => $latestScore->fixed_issues ?? 0,
                    'time_saved_minutes'          => $latestScore->time_saved_minutes ?? 0,
                    'score_confidence'            => $latestScore->score_confidence . '%',
                    'status'                      => $latestScore->status,
                    'timestamp'                   => $latestScore->created_at->toIso8601String(),
                    'created_at'                  => $latestScore->created_at,
                ];
            }

            $lastAnalysisDate = null;
            if (isset($seoData['created_at'])) {
                $lastAnalysisDate = is_string($seoData['created_at'])
                ? \Carbon\Carbon::parse($seoData['created_at'])
                : $seoData['created_at'];
            } elseif (isset($seoData['timestamp'])) {
                $lastAnalysisDate = \Carbon\Carbon::parse($seoData['timestamp']);
            }

            // Format response similar to dashboard
            $response = [
                'project_id'        => $projectId,
                'my_aio_pixel' => $project->status === 'active' ? 'Installed' : 'Not Installed',
                'my_aio_seo' => $project->status === 'active' ? 'Engaged' : 'Not Engaged',
                'my_aio_score'      => $seoData['site_score'],
                'fixed_issues'      => $seoData['fixed_issues'] ?? 0,
                'total_pages_found' => $seoData['total_pages_found'],
                'healthy_pages'     => $seoData['healthy_pages'],
                'time_saved'        => isset($seoData['time_saved_minutes']) && $seoData['time_saved_minutes'] > 0
                ? "{$seoData['time_saved_minutes']} Minutes"
                : '-',
                'pages_with_issues' => $seoData['pages_with_issues'],
                'last_analysis'     => $lastAnalysisDate ? $lastAnalysisDate->format('M d, Y') : 'N/A',
            ];

            return response()->json([
                'success' => true,
                'data'    => $response,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Failed to get latest SEO score: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve latest SEO score',
            ], 500);
        }
    }

/**
 * Get detailed SEO score breakdown
 */
    public function getSeoScoreDetails(Request $request, $projectId, $scoreId): JsonResponse
    {
        try {
            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $project = Project::where('id', $projectId)
                ->where('user_id', $user->id)
                ->first();

            if (! $project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            if ($project->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'status'  => 'inactive',
                    'message' => 'Cannot retrieve SEO score details. Project is not active.',
                ], 403);
            }

            $seoScore = SeoScore::where('id', $scoreId)
                ->where('project_id', $projectId)
                ->with(['pageScores', 'pageScores.issues'])
                ->first();

            if (! $seoScore) {
                return response()->json([
                    'success' => false,
                    'message' => 'SEO score not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data'    => $seoScore,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Failed to get SEO score details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve SEO score details',
            ], 500);
        }
    }

    public function calculateSeoScore(Request $request, $projectId): JsonResponse
    {
        try {
            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $project = Project::where('id', $projectId)
                ->where('user_id', $user->id)
                ->first();

            if (! $project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            if ($project->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'status'  => 'inactive',
                    'message' => 'Cannot calculate SEO score. Project is not active. Please activate the project and ensure the MyAIO plugin/crawler is installed.',
                ], 403); // 403 Forbidden - user is not allowed to perform this action
            }

            $progressKey = "seo_score_progress_{$projectId}_{$user->id}";
            if (cache()->has($progressKey)) {
                return response()->json([
                    'success' => false,
                    'message' => 'SEO score calculation is already in progress',
                    'status'  => 'already_processing',
                ], 409); // 409 Conflict
            }

            cache()->put($progressKey, true, now()->addMinutes(30));

            // Dispatch the job to calculate SEO score
            CalculateSEOScoreJob::dispatch($project, $user->id);

            return response()->json([
                'success' => true,
                'message' => 'SEO score calculation started',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Failed to start SEO calculation: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to start SEO calculation',
            ], 500);
        }
    }

/**
 * Check SEO score calculation status (STATUS ONLY - no data)
 */
    public function checkSeoScoreStatus(Request $request, $projectId): JsonResponse
    {
        try {
            $user = Auth::user();
            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $project = Project::where('id', $projectId)
                ->where('user_id', $user->id)
                ->first();

            if (! $project) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project not found',
                ], 404);
            }

            if ($project->status !== 'active') {
                // Project is deactivated - don't show any results
                return response()->json([
                    'success'        => false,
                    'status'         => 'inactive',
                    'message'        => 'Project is not active. Please activate the project and ensure the MyAIO plugin/crawler is installed.',
                    'project_status' => $project->status,
                ], 200);
            }

            // Check if calculation is in progress
            $progressKey = "seo_score_progress_{$projectId}_{$user->id}";
            if (cache()->has($progressKey)) {
                return response()->json([
                    'success' => true,
                    'status'  => 'processing',
                    'message' => 'SEO score calculation in progress',
                ], 200);
            }

            // Check cache for completed result
            $resultCacheKey = "seo_score_result_{$projectId}_{$user->id}";
            $cachedResult   = cache()->get($resultCacheKey);

            if ($cachedResult) {

                if (isset($cachedResult['status']) && $cachedResult['status'] === 'inactive') {
                    return response()->json([
                        'success' => false,
                        'status'  => 'inactive',
                        'message' => $cachedResult['message'] ?? 'Project is not active',
                    ], 200);
                }
                // Check if it's an error result
                if (isset($cachedResult['error']) && $cachedResult['error']) {
                    return response()->json([
                        'success' => false,
                        'status'  => 'failed',
                        'message' => $cachedResult['message'] ?? 'Calculation failed',
                    ], 200);
                }

                // Calculation completed successfully
                return response()->json([
                    'success' => true,
                    'status'  => 'completed',
                    'message' => 'SEO score calculation completed',
                ], 200);
            }

            // Check database for the latest score status
            $latestScore = SeoScore::where('project_id', $projectId)
                ->orderBy('created_at', 'desc')
                ->first();

            if (! $latestScore) {
                return response()->json([
                    'success' => true,
                    'status'  => 'not_started',
                    'message' => 'No SEO calculation found',
                ], 200);
            }

            // Just return the status - no data
            if ($latestScore->status === 'processing') {
                return response()->json([
                    'success' => true,
                    'status'  => 'processing',
                    'message' => 'SEO score calculation in progress',
                ], 200);
            } elseif (in_array($latestScore->status, ['completed', 'completed_with_errors', 'partial_analysis'])) {
                return response()->json([
                    'success'  => true,
                    'status'   => 'completed',
                    'message'  => 'SEO score calculation completed',
                    'score_id' => $latestScore->id, // Just return the ID
                ], 200);
            } elseif ($latestScore->status === 'failed') {
                return response()->json([
                    'success' => false,
                    'status'  => 'failed',
                    'message' => 'SEO score calculation failed',
                ], 200);
            }

            return response()->json([
                'success' => true,
                'status'  => 'unknown',
                'message' => 'Unknown status',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Failed to check SEO score status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to check calculation status',
            ], 500);
        }
    }
}
