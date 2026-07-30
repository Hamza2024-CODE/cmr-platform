<?php

namespace App\DTOs;

use App\Enums\DocumentType;
use Illuminate\Http\UploadedFile;

class DocumentUploadData
{
    public function __construct(
        public readonly int $applicationId,
        public readonly DocumentType $documentType,
        public readonly UploadedFile $file,
        public readonly ?string $clientSha256 = null,
    ) {}

    public static function fromRequest(array $data, UploadedFile $file): self
    {
        return new self(
            applicationId: (int) $data['application_id'],
            documentType: DocumentType::from($data['document_type']),
            file: $file,
            clientSha256: $data['sha256'] ?? null,
        );
    }
}
