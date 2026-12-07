<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

use KeihartOnline\JouwHoesjeApi\Enums\CustomDesignEffectEnum;
use KeihartOnline\JouwHoesjeApi\Enums\CustomDesignFitTypeEnum;

final readonly class CustomDesignSettingsDto
{
    /**
     * @param  array{background: ?string, stickers: array<int, array{uploadId: int, x: float, y: float, width: float, rotation: float}>}|null  $stickerData  x/y is the centre of a sticker; x, y and width are percentages of the print area
     */
    public function __construct(
        public CustomDesignEffectEnum $effect,
        public CustomDesignFitTypeEnum $fitType,
        public ?array $coverData,
        public array $containData,
        public ?array $stickerData = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            effect: CustomDesignEffectEnum::from($data['effect']),
            fitType: CustomDesignFitTypeEnum::from($data['fit_type']),
            coverData: $data['cover_data'] ?? null,
            containData: $data['contain_data'] ?? null,
            stickerData: $data['sticker_data'] ?? null,
        );
    }
}
