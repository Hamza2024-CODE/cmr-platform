<?php

namespace App\Http\Controllers;

use App\DTOs\DocumentUploadData;
use App\Models\Document;
use App\Services\AuditLogger;
use App\Services\DocumentService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(
        protected DocumentService $documentService
    ) {}

    /**
     * Upload a new candidate document.
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'application_id' => ['required', 'integer', 'exists:applications,id'],
            'document_type' => ['required', 'string'],
            'file' => ['required', 'file', 'max:10240'], // 10MB
        ]);

        try {
            $dto = DocumentUploadData::fromRequest($request->all(), $request->file('file'));
            $document = $this->documentService->storeDocument($dto);

            return response()->json([
                'status' => 'success',
                'message' => __('تم رفع الوثيقة بنجاح.'),
                'document' => [
                    'public_id' => $document->public_id,
                    'document_type' => $document->document_type,
                    'status' => $document->status,
                ],
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Authorized stream download of private document file.
     */
    public function download(Document $document): StreamedResponse|JsonResponse
    {
        // 1. Authorize download via Policy
        if (Gate::denies('download', $document)) {
            return response()->json(['message' => __('غير مصرح لك بتحميل هذه الوثيقة.')], 403);
        }

        $latestVersion = $document->latestVersion;

        if (! $latestVersion || ! Storage::disk($latestVersion->storage_disk)->exists($latestVersion->storage_path)) {
            return response()->json(['message' => __('الملف غير موجود في الخزن الآمن.')], 404);
        }

        AuditLogger::log(
            action: 'document_downloaded',
            entityType: 'Document',
            entityId: $document->id
        );

        return Storage::disk($latestVersion->storage_disk)->download(
            $latestVersion->storage_path,
            $latestVersion->original_name,
            ['Content-Type' => $latestVersion->detected_mime]
        );
    }
}
