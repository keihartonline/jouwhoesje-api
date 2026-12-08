<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

use KeihartOnline\JouwHoesjeApi\Enums\CustomDesignModeEnum;
use KeihartOnline\JouwHoesjeApi\Enums\CustomDesignQualityEnum;
use KeihartOnline\JouwHoesjeApi\Enums\CustomDesignWarningTextEnum;
use KeihartOnline\JouwHoesjeApi\Enums\ProductGroupCategoryEnum;

final readonly class CustomDesignDto
{
    public function __construct(
        public string $customDesignToken,
        public string $sku,
        public DeviceDto $device,
        public MaskDto $mask,
        public string $name,
        public int $price,
        public ?string $preview,
        public ?UploadDto $upload,
        /** @var UploadDto[] */
        public array $recentUploads,
        public CustomDesignSettingsDto $settings,
        public CustomDesignQualityEnum $quality,
        public DimensionsDto $dimensions,
        public array $colourVariants,
        public ?CustomDesignWarningTextEnum $warningText,
        public ?CustomDesignModeEnum $mode = null,
        /** @var UploadDto[] */
        public array $stickerUploads = [],
        // De foto met het gekozen effect, zonder effect null
        public ?string $effectUpload = null,
        public ?ProductGroupCategoryEnum $category = null,
        // Tegelbare nerf die over het ontwerp ligt
        public ?string $grain = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            customDesignToken: $data['custom_design_token'],
            sku: $data['sku'],
            device: DeviceDto::fromArray($data['device']),
            mask: MaskDto::fromArray($data['mask']),
            name: $data['name'],
            price: $data['price'],
            preview: $data['preview'],
            upload: ! blank($data['upload']) ? UploadDto::fromArray($data['upload']) : null,
            recentUploads: array_map(
                fn (array $row) => UploadDto::fromArray($row),
                $data['recent_uploads']
            ),
            settings: CustomDesignSettingsDto::fromArray($data['settings']),
            quality: CustomDesignQualityEnum::from($data['quality']),
            dimensions: DimensionsDto::fromArray($data['dimensions']),
            colourVariants: array_map(
                fn (array $row) => CustomDesignColourVariantDto::fromArray($row),
                $data['colour_variants']
            ),
            warningText: ! blank($data['warning_text'])
                ? CustomDesignWarningTextEnum::from($data['warning_text'])
                : null,
            mode: CustomDesignModeEnum::tryFrom($data['mode'] ?? ''),
            stickerUploads: array_map(
                fn (array $row) => UploadDto::fromArray($row),
                $data['sticker_uploads'] ?? []
            ),
            effectUpload: $data['effect_upload'] ?? null,
            category: ProductGroupCategoryEnum::tryFrom($data['category'] ?? ''),
            grain: $data['grain'] ?? null,
        );
    }
}
