<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\LaboratoryResult;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaboratoryResultAttachmentController extends Controller
{
    public function __invoke(LaboratoryResult $laboratoryResult): StreamedResponse
    {
        Gate::authorize('view', $laboratoryResult);
        abort_unless($laboratoryResult->attachment_path && Storage::disk('local')->exists($laboratoryResult->attachment_path), 404);

        return Storage::disk('local')->download(
            $laboratoryResult->attachment_path,
            $laboratoryResult->attachment_original_name ?: 'laboratory-result',
            ['Content-Type' => $laboratoryResult->attachment_mime_type ?: 'application/octet-stream'],
        );
    }
}
