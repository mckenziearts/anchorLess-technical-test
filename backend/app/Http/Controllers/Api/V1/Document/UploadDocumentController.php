<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Document;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\V1\UploadDocumentRequest;
use App\Http\Resources\MediaResource;
use App\Models\VisaDocument;
use Illuminate\Http\JsonResponse;

class UploadDocumentController extends ApiController
{
    public function __invoke(UploadDocumentRequest $request): JsonResponse
    {
        $document = VisaDocument::firstOrCreate(['user_id' => $request->user()->id]);

        $media = $document
            ->addMediaFromRequest('file')
            ->usingFileName(time() . '_' . $request->file('file')->getClientOriginalName())
            ->toMediaCollection($request->validated('category'));

        return $this->created(new MediaResource($media));
    }
}
