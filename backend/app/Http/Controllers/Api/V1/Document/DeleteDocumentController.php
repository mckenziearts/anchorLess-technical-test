<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Document;

use App\Http\Controllers\Api\ApiController;
use Illuminate\Http\JsonResponse;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

final class DeleteDocumentController extends ApiController
{
    public function __invoke(Media $media): JsonResponse
    {
        $media->delete();

        return $this->noContent();
    }
}
