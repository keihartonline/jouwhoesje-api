<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

use KeihartOnline\JouwHoesjeApi\Enums\StockStatusEnum;

final readonly class CustomDesignOptionDto
{
    /**
     * @param  string[]  $skus
     * @param  int[]  $prices
     * @param  CustomDesignOptionDto[]  $options
     * @param  CustomDesignHighlightDto[]  $highlights
     */
    public function __construct(
        public array $skus,
        public array $prices,
        public string $name,
        public ?string $description,
        public array $options,
        public array $colours,
        public array $specifications,
        public ?MediaDto $firstMedia = null,
        public StockStatusEnum $stockStatus = StockStatusEnum::IN_STOCK,
        public bool $disabled = false,
        public array $highlights = [],
        public ?string $title = null,
        public ?string $illustrationSvg = null,
        public ?string $printAreaSvg = null,
        // Alleen op de opties binnen een type met meerdere uitvoeringen
        public ?string $variantLabel = null,
        public ?string $nameAddition = null,
    ) {}

    public function hasVariants(): bool
    {
        return ($this->options[0]->variantLabel ?? null) !== null;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            skus: $data['skus'],
            prices: $data['prices'],
            name: $data['name'],
            description: $data['description'] ?? null,
            options: array_map(
                fn (array $row) => CustomDesignOptionDto::fromArray($row),
                $data['options'] ?? []
            ),
            colours: $data['colours'] ?? [],
            specifications: array_map(
                fn ($row) => SpecificationDto::fromArray($row),
                $data['specifications'] ?? []
            ),
            firstMedia: ! blank($data['first_media'])
                ? MediaDto::fromArray($data['first_media'])
                : null,
            stockStatus: StockStatusEnum::tryFrom($data['stock_status'] ?? '') ?? StockStatusEnum::IN_STOCK,
            disabled: $data['disabled'] ?? false,
            highlights: array_map(
                fn (array $row) => CustomDesignHighlightDto::fromArray($row),
                $data['highlights'] ?? []
            ),
            title: $data['title'] ?? null,
            illustrationSvg: $data['illustration_svg'] ?? null,
            printAreaSvg: $data['print_area_svg'] ?? null,
            variantLabel: $data['variant_label'] ?? null,
            nameAddition: $data['name_addition'] ?? null,
        );
    }
}
