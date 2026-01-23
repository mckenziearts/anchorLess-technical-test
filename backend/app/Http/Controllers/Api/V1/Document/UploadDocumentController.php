<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Document;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\V1\UploadDocumentRequest;
use App\Http\Resources\MediaResource;
use App\Models\User;
use App\Models\VisaDocument;
use Illuminate\Http\JsonResponse;

final class UploadDocumentController extends ApiController
{
    public function __invoke(UploadDocumentRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $document = VisaDocument::query()->firstOrCreate(['user_id' => $user->id]);

        /** @var string $category */
        $category = $request->validated('category');

        $media = $document
            ->addMediaFromRequest('file')
            ->usingFileName(time().'_'.$request->file('file')->getClientOriginalName())
            ->toMediaCollection($category);

        return $this->created(new MediaResource($media));
    }
}
