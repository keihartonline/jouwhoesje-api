<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

use KeihartOnline\JouwHoesjeApi\Enums\DeviceTypeEnum;

final readonly class BrandDto
{
    /**
     * @param  DeviceDto[]  $devices
     */
    public function __construct(
        public int $brandId,
        public string $name,
        public ?string $slug,
        public ?string $usp,
        public int $coversCount,
        public int $customizableCount,
        public array $devices,
        public array $series,
        public DeviceTypeEnum $type,
        public bool $isPopular = false,
        public ?MediaDto $firstMedia = null,
        public ?string $customDesignText = null,
        public ?string $coversIntro = null,
        public ?string $coversDescription = null,
        public ?MediaDto $logo = null,
    ) {}

    public static function fromArray(array $data): self
    {
        $devices = array_map(
            fn (array $deviceData) => DeviceDto::fromArray($deviceData),
            $data['devices'] ?? []
        );

        return new self(
            brandId: $data['brand_id'],
            name: $data['name'],
            slug: $data['slug'] ?? null,
            usp: $data['usp'] ?? null,
            coversCount: $data['covers_count'] ?? 0,
            customizableCount: $data['customizable_count'] ?? 0,
            devices: $devices,
            series: $data['series'] ?? [],
            type: DeviceTypeEnum::from($data['type']),
            isPopular: $data['is_popular'] ?? false,
            firstMedia: ! blank($data['media'] ?? null)
                ? MediaDto::fromArray($data['media'][0])
                : null,
            customDesignText: $data['custom_design_text'] ?? null,
            coversIntro: $data['covers_intro'] ?? null,
            coversDescription: $data['covers_description'] ?? null,
            logo: ! blank($data['logo'] ?? null)
                ? MediaDto::fromArray($data['logo'])
                : null,
        );
    }
}
