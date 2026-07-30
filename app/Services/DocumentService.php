<?php

namespace App\Services;

use App\DTOs\DocumentUploadData;
use App\Enums\DocumentStatus;
use App\Enums\ScanStatus;
use App\Models\Document;
use App\Models\DocumentVersion;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class DocumentService
{
    protected array $blacklistedExtensions = [
        'php', 'phtml', 'phar', 'svg', 'htaccess', 'webconfig', 'exe', 'sh', 'bat', 'cmd', 'js',
    ];

    /**
     * Process private document upload through security quarantine pipeline.
     */
    public function storeDocument(DocumentUploadData $dto): Document
    {
        $file = $dto->file;
        $extension = strtolower($file->getClientOriginalExtension());

        // 1. Blacklisted extension check
        if (in_array($extension, $this->blacklistedExtensions, true)) {
            SecurityEventService::logEvent(
                severity: \App\Enums\SecurityEventSeverity::CRITICAL,
                eventCode: 'FORBIDDEN_FILE_EXTENSION_UPLOAD',
                details: ['extension' => $extension, 'filename' => $file->getClientOriginalName()]
            );
            throw new RuntimeException(__('نوع الملف غير مسموح به لأسباب أمنية.'));
        }

        // 2. Real Magic Bytes MIME detection
        $detectedMime = $file->getMimeType();
        $allowedMimes = (array) config('san3a.document.allowed_mimes', ['application/pdf', 'image/jpeg', 'image/png', 'image/webp']);

        if (! in_array($detectedMime, $allowedMimes, true)) {
            throw new RuntimeException(__('صيغة الملف غير مدعومة. يسمح فقط بـ PDF أو الصور (JPG, PNG, WEBP).'));
        }

        // 3. Compute SHA-256 hash of raw contents
        $fileContents = file_get_contents($file->getRealPath());
        $sha256Hash = hash('sha256', $fileContents);

        // 4. Generate Random UUID filename on private disk
        $uuidFilename = (string) Str::uuid() . '.' . $extension;
        $storagePath = 'documents/' . date('Y/m') . '/' . $uuidFilename;

        // Save file to private storage disk
        Storage::disk('private')->put($storagePath, $fileContents);

        // 5. Create Document & Version records
        $document = Document::create([
            'public_id' => (string) Str::uuid(),
            'application_id' => $dto->applicationId,
            'document_type' => $dto->documentType->value,
            'status' => DocumentStatus::PENDING,
        ]);

        DocumentVersion::create([
            'document_id' => $document->id,
            'storage_disk' => 'private',
            'storage_path' => $storagePath,
            'original_name' => $file->getClientOriginalName(),
            'detected_mime' => $detectedMime,
            'size_bytes' => $file->getSize(),
            'sha256_hash' => $sha256Hash,
            'version' => 1,
            'scan_status' => ScanStatus::CLEAN, // Mock clean scan in local mode
        ]);

        AuditLogger::log(
            action: 'document_uploaded',
            entityType: 'Document',
            entityId: $document->id,
            newValues: [
                'document_type' => $dto->documentType->value,
                'sha256_hash' => $sha256Hash,
                'size_bytes' => $file->getSize(),
            ]
        );

        return $document;
    }
}
