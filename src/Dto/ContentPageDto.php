<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

use KeihartOnline\JouwHoesjeApi\Enums\ContentPageTypeEnum;

final readonly class ContentPageDto
{
    /**
     * @param  MediaDto[]  $examples
     * @param  string[]  $locales  Locales waarin de pagina vertaald is, voor de hreflang-links
     */
    public function __construct(
        public ContentPageTypeEnum $type,
        public string $title,
        public ?string $subtitle,
        public string $intro,
        public ?string $description,
        public string $metaTitle,
        public string $metaDescription,
        public ?MediaDto $hero,
        public array $examples,
        public array $locales,
        public ?string $faqTag = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            type: ContentPageTypeEnum::from($data['type']),
            title: $data['title'],
            subtitle: $data['subtitle'] ?? null,
            intro: $data['intro'],
            description: $data['description'] ?? null,
            metaTitle: $data['meta_title'],
            metaDescription: $data['meta_description'],
            hero: ! blank($data['hero'] ?? null)
                ? MediaDto::fromArray($data['hero'])
                : null,
            examples: array_map(MediaDto::fromArray(...), $data['examples'] ?? []),
            locales: $data['locales'] ?? [],
            faqTag: $data['faq_tag'] ?? null,
        );
    }
}
