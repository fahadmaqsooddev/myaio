<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\knowledgeGraphService;
use App\Models\User;
use App\Models\Profile;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserOnboardingController extends Controller
{
    public function onboardUser(Request $request)
    {
        // Validating Request
        $validatedPayload = $request->validate([
            'full_name'                 => 'nullable|string|max:255',
            'email'                     => 'required|string|email|max:255',
            'contact_number'            => ['required', 'string', 'regex:/^\+?1?\s?(?:\([2-9]\d{2}\)|[2-9]\d{2})[-.\s]?[2-9]\d{2}[-.\s]?\d{4}$/'],
            'secondary_contact_number'  => ['nullable', 'string', 'regex:/^\+?1?\s?(?:\([2-9]\d{2}\)|[2-9]\d{2})[-.\s]?[2-9]\d{2}[-.\s]?\d{4}$/'],
            // 'country'                   => 'required|in:US,CA',
            'website'                   => 'required|url',
            'PBN'                       => 'required|string|max:255',
            'DBN'                       => 'nullable|string|max:255',
            'LBN'                       => 'required|string|max:255',
            'city'                      => 'required|string|max:255',
            'country'                   => 'required|string|max:255',
            'state'                     => 'required|string|max:255',
            'zip_code'               => 'required|string|max:255',
            'street_address'            => 'nullable|string|max:255',
            // 'business_address_url'      => 'required|url',
            'entity_type'               => 'required|in:LLC,Corporation,Partnership,Non-Profit,Sole Proprietorship',
            'EIN'                       => 'required|digits:9',
            'Date_of_birth'             => 'required|date_format:d-m-Y',
            'business_industry'         => 'nullable|string|max:65535',
            'services'                  => 'nullable|array', // Added services validation
            'services.*'                => 'nullable|string|max:255',
            'last_step'                 => 'required|integer',
        ], [
            'contact_number.regex'           => 'contact_number must be a valid US/CA phone number.',
            'secondary_contact_number.regex' => 'secondary_contact_number must be a valid US/CA phone number.',
            'Date_of_birth.date_format'      => 'Date_of_birth must match dd-mm-YYYY (e.g., 31-12-1990).',
        ]);

        try {
            $data = DB::transaction(function () use ($validatedPayload) {
                // User update
                $user = User::where('email', $validatedPayload['email'])->first();

                if (!$user) {
                    throw new \Exception("User not found with email: {$validatedPayload['email']}", 404);
                }
                $user->phone                  = $validatedPayload['contact_number'];
                $user->secondary_phone_number = $validatedPayload['secondary_contact_number'] ?? null;
                $user->birth_date             = Carbon::createFromFormat('d-m-Y', $validatedPayload['Date_of_birth'])->format('Y-m-d');
                $user->last_step              = $validatedPayload['last_step'] ?? 0;
                $user->save();

                // Profile create
                $profile = new Profile;
                $profile->user_id                        = $user->id;
                // $profile->country                        = $validatedPayload['country'];
                $profile->web                            = $validatedPayload['website'];
                $profile->public_business_name           = $validatedPayload['PBN'];
                $profile->doing_business_name            = $validatedPayload['DBN'];
                $profile->legal_business_name            = $validatedPayload['LBN'];
                $profile->entity_type                    = $validatedPayload['entity_type'];
                $profile->business_industry              = $validatedPayload['business_industry'] ?? null;
                $profile->employee_identification_number = $validatedPayload['EIN'];
                $profile->city = $validatedPayload['city'];
                $profile->country = $validatedPayload['country'];
                $profile->state = $validatedPayload['state'];
                $profile->zip_code = $validatedPayload['zip_code'];
                $profile->street_address = $validatedPayload['street_address'];
                // $profile->business_address_url           = $validatedPayload['business_address_url'];
                $profile->save();

                // Project create
                $project = new Project;
                $project->name           = $validatedPayload['PBN'];
                $project->url            = $validatedPayload['website'];
                $project->website_id     = Str::uuid();
                $project->status         = 'deactive';
                $project->project_type   = 'wordpress plugin';
                $project->user_id        = $user->id;
                $project->project_status = 'deactive';
                $project->save();

                // Save services
                if ($validatedPayload['services']) {
                    foreach ($validatedPayload['services'] as $service) {
                        knowledgeGraphService::create([
                            'project_id'  => $project->id,
                            'service' => $service,
                        ]);
                    }
                }

                return [
                    'user'    => $user->fresh(),
                    'profile' => $profile->fresh(),
                    'project' => $project->fresh(),
                ];
            });

            return response()->json([
                'message' => 'User Qualified Successfully.',
                'data'    => $data,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Onboarding failed.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function updateLastStep(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|integer|exists:users,id',
        'last_step' => 'required|integer',
    ]);

    try {
        $user = User::find($validated['user_id']);

        $user->last_step = $validated['last_step'];
        $user->save();

        return response()->json([
            'message' => 'Last step updated successfully.',
            'data' => [
                'user_id' => $user->id,
                'last_step' => $user->last_step,
            ],
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Failed to update last step.',
            'error' => $e->getMessage(),
        ], 500);
    }
}
}
