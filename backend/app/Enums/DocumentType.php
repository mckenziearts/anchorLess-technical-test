<?php

declare(strict_types=1);

namespace App\Enums;

enum DocumentType: string
{
    case Identity = 'identity';
    case Photos = 'photos';
    case Supporting = 'supporting';

    public function getLabel(): string
    {
        return match ($this) {
            self::Identity => __('Identity'),
            self::Photos => __('Photos'),
            self::Supporting => __('Supporting'),
        };
    }
}
