<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

use KeihartOnline\JouwHoesjeApi\Enums\DeviceTypeEnum;
use KeihartOnline\JouwHoesjeApi\Enums\LabelEnum;
use KeihartOnline\JouwHoesjeApi\Enums\ProductStatusEnum;
use KeihartOnline\JouwHoesjeApi\Enums\ProductTypeEnum;
use KeihartOnline\JouwHoesjeApi\Enums\StockStatusEnum;

final class ResultDto
{
    /**
     * @param  SpecificationDto[]  $specifications
     * @param  LabelEnum[]  $labels
     * @param  array<string, string>  $alternates
     * @param  MediaDto[]  $media
     * @param  CustomDesignHighlightDto[]  $highlights
     * @param  ResultVariantDto[]  $variants
     */
    public function __construct(
        public string $id,
        public ProductTypeEnum $productType,
        public string $slug,
        public StockStatusEnum $stockStatus,
        public ProductStatusEnum $status,
        public ?int $amountLeft,
        public int $suggestedRetailPrice,
        public int $weightGrams,
        public string $articleNumber,
        public ?string $ean,
        public string $title,
        public ?string $subtitle,
        public ?string $name,
        public string $description,
        public ?string $metaDescription,
        public ?string $variantDescription,
        public ?string $emoji,
        public int $price,
        public ?string $deviceName,
        public ?string $deviceSlug,
        public ?string $deviceCombinedName,
        public array $deviceAllNames,
        public ?DeviceTypeEnum $deviceType,
        public ?int $family,
        public ?string $brandName,
        public ?string $brandSlug,
        public array $specifications,
        public array $labels,
        public ?int $designCollectionId,
        public array $alternates,
        public array $media,
        public ?DeviceDto $device = null,
        public ?string $metaTitle = null,
        public array $highlights = [],
        public ?int $designId = null,
        public array $variants = [],
    ) {}

    public function firstMedia(): ?MediaDto
    {
        return ! blank($this->media) ? $this->media[0] : null;
    }

    public function firstMediaUrl(): ?string
    {
        return $this->firstMedia()?->conversions['lg'] ?? null;
    }

    public function noLongerAvailable(): bool
    {
        return ! in_array($this->status, ProductStatusEnum::presentableStatuses())
            && $this->stockStatus === StockStatusEnum::OUT_OF_STOCK;
    }

    public function isSellable(): bool
    {
        return in_array($this->stockStatus, [StockStatusEnum::LOW_STOCK, StockStatusEnum::IN_STOCK]);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            productType: ProductTypeEnum::from($data['product_type']),
            slug: $data['slug'],
            stockStatus: StockStatusEnum::from($data['stock_status']),
            status: ProductStatusEnum::from($data['status']),
            amountLeft: $data['amount_left'],
            suggestedRetailPrice: $data['suggested_retail_price'] ?? 0,
            weightGrams: $data['weight_grams'],
            articleNumber: $data['article_number'],
            ean: $data['ean'],
            title: $data['title'],
            subtitle: $data['subtitle'],
            name: $data['name'],
            description: $data['description'],
            metaDescription: $data['meta_description'],
            variantDescription: $data['variant_description'],
            emoji: $data['emoji'],
            price: $data['price'],
            deviceName: $data['device_name'],
            deviceSlug: $data['device_slug'],
            deviceCombinedName: $data['device_combined_name'],
            deviceAllNames: $data['device_all_names'] ?? [],
            deviceType: $data['device_type'] !== null
                ? DeviceTypeEnum::tryFrom($data['device_type'])
                : null,
            family: $data['family'],
            brandName: $data['brand_name'],
            brandSlug: $data['brand_slug'],
            specifications: array_map(
                fn ($row) => SpecificationDto::fromArray($row),
                $data['specifications'] ?? []
            ),
            labels: array_map(
                fn (string $label) => LabelEnum::from($label),
                $data['labels']
            ),
            designCollectionId: $data['design_collection_id'] ?? null,
            alternates: $data['alternates'] ?? [],
            media: array_map(
                fn (array $row) => MediaDto::fromArray($row),
                $data['media']
            ),
            device: ! blank($data['device'])
                ? DeviceDto::fromArray($data['device'])
                : null,
            metaTitle: $data['meta_title'] ?? null,
            highlights: array_map(
                fn (array $row) => CustomDesignHighlightDto::fromArray($row),
                $data['highlights'] ?? []
            ),
            designId: $data['design_id'] ?? null,
            variants: array_map(
                fn (array $row) => ResultVariantDto::fromArray($row),
                $data['variants'] ?? []
            ),
        );
    }
}
