<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

final readonly class StickerTextureDto
{
    public function __construct(
        public int $id,
        public string $name,
        public string $thumbUrl,
        public string $previewUrl,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            thumbUrl: $data['thumb_url'],
            previewUrl: $data['preview_url'],
        );
    }
}
