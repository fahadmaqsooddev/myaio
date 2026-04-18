<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function getPendingTasks()
    {
        try {
            $tasks = Task::where('user_id', auth()->id())
                ->where('status', 'pending')
                ->orderBy('due_date', 'asc')
                ->take(5)
                ->get();

            return response()->json([
                'status' => 'success',
                'tasks' => $tasks
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch pending tasks'
            ], 500);
        }
    }

    public function getRecentActivity()
    {
        try {
            $activities = Task::where('user_id', auth()->id())
                ->whereNotNull('completed_at')
                ->orderBy('completed_at', 'desc')
                ->take(5)
                ->get();

            return response()->json([
                'status' => 'success',
                'activities' => $activities
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch recent activities'
            ], 500);
        }
    }
} 