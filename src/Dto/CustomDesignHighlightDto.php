<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

final readonly class CustomDesignHighlightDto
{
    public function __construct(
        public string $title,
        public ?string $description,
        public ?MediaDto $media,
        public bool $showBrandLogo = false,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            description: $data['description'] ?? null,
            media: ! blank($data['media'] ?? null)
                ? MediaDto::fromArray($data['media'])
                : null,
            showBrandLogo: $data['show_brand_logo'] ?? false,
        );
    }
}
