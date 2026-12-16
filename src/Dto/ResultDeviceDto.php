<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

final readonly class ResultDeviceDto
{
    public function __construct(
        public string $slug,
        public int $designId,
        public ?int $productGroupId,
        public string $deviceSlug,
        public string $deviceName,
        public string $brandName,
        public string $brandSlug,
        public ?string $series = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            slug: $data['slug'],
            designId: $data['design_id'],
            productGroupId: $data['product_group_id'],
            deviceSlug: $data['device_slug'],
            deviceName: $data['device_name'],
            brandName: $data['brand_name'],
            brandSlug: $data['brand_slug'],
            series: $data['series'] ?? null,
        );
    }
}
