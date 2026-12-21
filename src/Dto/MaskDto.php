<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

final readonly class MaskDto
{
    public function __construct(
        public int $dimensionWidthMm,
        public int $dimensionHeightMm,
        public int $dimensionWidthPx,
        public int $dimensionHeightPx,
        public float $left,
        public float $top,
        public float $width,
        public float $height,
        public float $ratio,
        public MediaDto $bottomMedia,
        public MediaDto $topMedia,
        public MediaDto $maskMedia,
        public ?string $svgOutline = null,
        public ?string $svgHoles = null,
        // Percentage van de breedte van het drukvlak; null is gewoon het midden
        public ?float $centerX = null,
        // Geschatte breedte van de boekrug rond centerX, in dezelfde procenten
        public ?float $spineWidth = null,
        public bool $allowsTransparentBackground = true,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            dimensionWidthMm: $data['dimension_width_mm'],
            dimensionHeightMm: $data['dimension_height_mm'],
            dimensionWidthPx: $data['dimension_width_px'],
            dimensionHeightPx: $data['dimension_height_px'],
            left: $data['left'],
            top: $data['top'],
            width: $data['width'],
            height: $data['height'],
            ratio: $data['ratio'],
            bottomMedia: MediaDto::fromArray($data['bottom_media']),
            topMedia: MediaDto::fromArray($data['top_media']),
            maskMedia: MediaDto::fromArray($data['mask_media']),
            svgOutline: $data['svg_outline'] ?? null,
            svgHoles: $data['svg_holes'] ?? null,
            centerX: $data['center_x'] ?? null,
            spineWidth: $data['spine_width'] ?? null,
            allowsTransparentBackground: $data['allows_transparent_background'] ?? true,
        );
    }
}
