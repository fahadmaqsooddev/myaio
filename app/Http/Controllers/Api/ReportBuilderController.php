<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Report;

class ReportBuilderController extends Controller
{
    public function index(Request $request)
    {
        
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        $validated = $request->validate([
            'total_pages_found'      => 'required|integer|min:0',
            'healthy_pages'          => 'required|integer|min:0',
            'crawler_issues_total'   => 'required|integer|min:0',
            'issues_fixed'           => 'required|integer|min:0',
        ]);

        $totalPages   = (int) $validated['total_pages_found'];
        $healthyPages = (int) $validated['healthy_pages'];
        $issuesTotal  = (int) $validated['crawler_issues_total'];
        $issuesFixed  = (int) $validated['issues_fixed'];

        // 1) create DB row
        $report = Report::create([
            'user_id'   => $user->id,
            'file_path' => 'pending',
        ]);

        // 2) generate pdf
        try {
            $pdf = Pdf::loadView('reports.report', [
                'user'          => $user,
                'report'        => $report,
                'totalPages'    => $totalPages,
                'healthyPages'  => $healthyPages,
                'issuesTotal'   => $issuesTotal,
                'issuesFixed'   => $issuesFixed,
            ])->setPaper('a4');

            $output = $pdf->output();
        } catch (\Throwable $e) {
            Log::error("❌ PDF generation failed", ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'PDF generation failed'], 500);
        }

        // 3) save file to S3
        $fileName = 'SEO_Report_' . $report->id . '_' . time() . '.pdf';
        $relativePath = 'reports/' . $fileName;

        try {
            $saved = Storage::disk('s3')->put($relativePath, $output, [
                'visibility' => 'private',         // ✅ recommended
                'ContentType' => 'application/pdf',
            ]);

            if (!$saved) {
                return response()->json(['success' => false, 'message' => 'PDF save failed'], 500);
            }
        } catch (\Throwable $e) {
            Log::error("❌ S3 upload failed", ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'S3 upload failed'], 500);
        }

        // 4) update db
        $report->update(['file_path' => $relativePath]);

        // ✅ return actual PDF bytes (same as before)
        return response($output, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $fileName . '"');
    }

    public function list(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $perPage = (int) $request->get('per_page', 10);
        $search  = trim((string) $request->get('search', ''));

        $query = Report::query()
            ->where('user_id', $user->id)
            ->orderByDesc('id');

        if ($search !== '') {
            $query->where('file_path', 'like', '%' . $search . '%');
        }

        $paginated = $query->paginate($perPage);

        $data = $paginated->getCollection()->map(function ($r) {
            $downloadUrl = null;

            if ($r->file_path && $r->file_path !== 'pending') {
                // ✅ Private file: signed temporary URL
                $downloadUrl = Storage::disk('s3')->temporaryUrl(
                    $r->file_path,
                    now()->addMinutes(30));
            }

            return [
                'id'           => $r->id,
                'user_id'      => $r->user_id,
                'file_path'    => $r->file_path,
                'file_name'    => basename($r->file_path),
                'created_at'   => $r->created_at,
                'updated_at'   => $r->updated_at,
                'download_url' => $downloadUrl,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'per_page'     => $paginated->perPage(),
                'total'        => $paginated->total(),
                'last_page'    => $paginated->lastPage(),
            ]
        ]);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $report = Report::where('user_id', $user->id)->where('id', $id)->first();
        if (!$report) {
            return response()->json(['success' => false, 'message' => 'Not found'], 404);
        }

        if ($report->file_path && $report->file_path !== 'pending') {
            try {
                Storage::disk('s3')->delete($report->file_path);
            } catch (\Throwable $e) {
                Log::warning("⚠️ S3 delete failed", ['error' => $e->getMessage()]);
            }
        }

        $report->delete();

        return response()->json(['success' => true, 'message' => 'Deleted']);
    }
}
