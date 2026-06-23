<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreDocumentRequest;
use App\Models\Assignment;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use App\Services\DocumentUploadService;
use App\Services\SimilarityPdfExportService;
use App\Services\SimilarityReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class DocumentController extends Controller
{
    public function __construct(private readonly DocumentRepositoryInterface $documents) {}

    public function index(): View
    {
        return view('student.documents.index', [
            'documents' => $this->documents->paginateForUser(auth()->user()),
        ]);
    }

    public function create(): View
    {
        return view('student.documents.create', [
            'assignments' => Assignment::query()
                ->where('is_active', true)
                ->with('course')
                ->orderBy('deadline_at')
                ->get(),
        ]);
    }

    public function show(int $document, SimilarityReportService $reports): View
    {
        $document = auth()->user()
            ->documents()
            ->with(['assignment.course', 'fingerprints'])
            ->findOrFail($document);

        return view('student.documents.show', [
            'document' => $document,
            'report' => $reports->documentReport($document),
        ]);
    }

    public function export(int $document, SimilarityReportService $reports, SimilarityPdfExportService $pdf): \Symfony\Component\HttpFoundation\Response
    {
        $document = auth()->user()->documents()->with(['assignment.course'])->findOrFail($document);

        return $pdf->download($document, $reports->documentReport($document));
    }

    public function store(StoreDocumentRequest $request, DocumentUploadService $service): RedirectResponse
    {
        $service->upload($request->user(), $request->file('document'), $request->validated());

        return redirect()
            ->route('student.documents.index')
            ->with('status', 'Dokumen berhasil diunggah dan metadata tersimpan.');
    }
}
