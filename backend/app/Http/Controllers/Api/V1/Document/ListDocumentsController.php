<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Document;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\MediaResource;
use App\Models\VisaDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListDocumentsController extends ApiController
{
    public function __invoke(Request $request): JsonResponse
    {
        $document = VisaDocument::query()->where('user_id', $request->user()->id)->first();

        if (! $document instanceof VisaDocument) {
            return $this->success([
                'documents' => [
                    'identity' => [],
                    'photos' => [],
                    'supporting' => [],
                ],
                'total' => 0,
            ]);
        }

        $media = $document->getMedia('*');

        $grouped = [
            'identity' => MediaResource::collection($media->where('collection_name', 'identity')->values()),
            'photos' => MediaResource::collection($media->where('collection_name', 'photos')->values()),
            'supporting' => MediaResource::collection($media->where('collection_name', 'supporting')->values()),
        ];

        return $this->success([
            'documents' => $grouped,
            'total' => $media->count(),
        ]);
    }
}
