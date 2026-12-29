<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

use KeihartOnline\JouwHoesjeApi\Enums\StockStatusEnum;

final class ResultVariantDto
{
    public function __construct(
        public string $articleNumber,
        public string $label,
        public int $price,
        public StockStatusEnum $stockStatus,
        public ?int $amountLeft,
    ) {}

    public function isSellable(): bool
    {
        return in_array($this->stockStatus, [StockStatusEnum::LOW_STOCK, StockStatusEnum::IN_STOCK]);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            articleNumber: $data['article_number'],
            label: $data['label'],
            price: $data['price'],
            stockStatus: StockStatusEnum::from($data['stock_status']),
            amountLeft: $data['amount_left'],
        );
    }
}
