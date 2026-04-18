<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PsychometricAnswer;
use App\Models\PsychometricOption;
use App\Models\PsychometricQuestion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PsychometricController extends Controller
{
    /**
     * Add single or multiple questions with options
     */
    public function addQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'questions'                 => 'required|array|min:1',
            'questions.*.question_text' => 'required|string|max:2000',
            'questions.*.options'       => 'required|array|min:2',
            'questions.*.options.*'     => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            DB::beginTransaction();

            $savedQuestions = [];

            foreach ($request->questions as $questionData) {
                $question = PsychometricQuestion::create([
                    'question_text' => $questionData['question_text'],
                    'is_active'     => true,
                ]);

                foreach ($questionData['options'] as $optionText) {
                    $question->options()->create([
                        'option_text' => $optionText,
                    ]);
                }

                $question->load('options');
                $savedQuestions[] = $question;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => count($savedQuestions) . ' question(s) added successfully',
                'data'    => $savedQuestions,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to add questions',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a question
     */
    public function updateQuestion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question_id'   => 'required|exists:psychometric_questions,id',
            'question_text' => 'sometimes|required|string|max:2000',
            'is_active'     => 'sometimes|required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $question = PsychometricQuestion::find($request->question_id);

            $question->update($request->only(['question_text', 'is_active']));

            return response()->json([
                'success' => true,
                'message' => 'Question updated successfully',
                'data'    => $question,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update question',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update an option
     */
    public function updateOption(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'option_id'   => 'required|exists:psychometric_options,id',
            'option_text' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $option = PsychometricOption::find($request->option_id);

            $option->update(['option_text' => $request->option_text]);

            return response()->json([
                'success' => true,
                'message' => 'Option updated successfully',
                'data'    => $option,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update option',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a question
     */
    public function deleteQuestion($id)
    {
        try {
            $question = PsychometricQuestion::find($id);

            if (! $question) {
                return response()->json([
                    'success' => false,
                    'message' => 'Question not found',
                ], 404);
            }

            $question->delete();

            return response()->json([
                'success' => true,
                'message' => 'Question deleted successfully',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete question',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all active questions with their options
     */
    public function getQuestions()
    {
        try {
            $questions = PsychometricQuestion::where('is_active', true)
                ->with('options')
                ->get();

            return response()->json([
                'success' => true,
                'data'    => $questions,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch questions',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store user's answers
     */
    public function storeAnswers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'               => 'required|exists:users,id',
            'answers'               => 'required|array|min:1',
            'answers.*.question_id' => 'required|exists:psychometric_questions,id',
            'answers.*.option_id'   => 'required|exists:psychometric_options,id',
            'last_step'             => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = User::find($request->user_id);

        try {
            DB::beginTransaction();

            $savedAnswers = [];

            foreach ($request->answers as $answer) {
                // Verify option belongs to the question
                $question       = PsychometricQuestion::with('options')->find($answer['question_id']);
                $validOptionIds = $question->options->pluck('id')->toArray();

                if (! in_array($answer['option_id'], $validOptionIds)) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Option ID {$answer['option_id']} does not belong to Question ID {$answer['question_id']}",
                    ], 422);
                }

                $savedAnswer = PsychometricAnswer::create([
                    'user_id'     => $request->user_id,
                    'question_id' => $answer['question_id'],
                    'option_id'   => $answer['option_id'],
                ]);

                $savedAnswers[] = $savedAnswer;
            }

            $user->last_step = $request->last_step ?? 0;
            $user->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Answers saved successfully',
                'data'    => [
                    'user_id' => $request->user_id,
                    'answers' => $savedAnswers,
                ],
                'last_step' => $user->last_step ?? 0,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to save answers',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get user's answers with question and option details
     */
    public function getUserAnswers($userId)
    {
        try {
            if (! User::where('id', $userId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                ], 404);
            }

            $answers = PsychometricAnswer::where('user_id', $userId)
                ->with(['question', 'option'])
                ->get();

            return response()->json([
                'success' => true,
                'data'    => [
                    'user_id'       => (int) $userId,
                    'total_answers' => $answers->count(),
                    'answers'       => $answers,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve answers',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

}
