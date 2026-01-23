<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Enums\DocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

final class UploadDocumentRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:4096'],
            'category' => ['required', new Enum(DocumentType::class)],
        ];
    }
}
