<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\SimilarityReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, SimilarityReportService $reports): View
    {
        $user = $request->user();

        return view('dashboard', [
            'totalDocuments' => $user->documents()->count(),
            'latestDocuments' => $user->documents()
                ->withMax('similarityResults', 'similarity_percentage')
                ->withMax('repositorySimilarityResults', 'similarity_percentage')
                ->latest('uploaded_at')
                ->limit(5)
                ->get(),
            'similaritySummary' => $reports->dashboardSummary($user),
        ]);
    }
}
