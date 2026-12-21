<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

use KeihartOnline\JouwHoesjeApi\Enums\CustomDesignEffectEnum;

final readonly class CustomDesignSettingsDto
{
    /**
     * @param  array{background: ?string, backgroundTextureId: ?int, stickers: array<int, array{uploadId: int, x: float, y: float, width: float, rotation: float}>}|null  $stickerData  x/y is the centre of a sticker; x, y and width are percentages of the print area
     * @param  array<int, array{text: string, fontId: int, colour: string, x: float, y: float, size: float, rotation: float}>  $texts  x/y is the centre of the text, x and y are percentages of the print area; size is the font size as a percentage of the print area width
     */
    public function __construct(
        public CustomDesignEffectEnum $effect,
        public ?array $coverData,
        public ?array $stickerData = null,
        public array $texts = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            effect: CustomDesignEffectEnum::from($data['effect']),
            coverData: $data['cover_data'] ?? null,
            stickerData: $data['sticker_data'] ?? null,
            texts: $data['texts'] ?? [],
        );
    }
}
