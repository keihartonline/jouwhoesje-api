<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

use Illuminate\Support\Carbon;

final readonly class CartItemDto
{
    public function __construct(
        public string $cartItemToken,
        public int $quantity,
        public int $unitPriceGross,
        public int $lineTotalGross,
        public int $lineTotalNet,
        public int $lineTotalVat,
        public ?int $giftPackagingId,
        public int $giftPackagingTotalGross,
        public int $giftPackagingTotalNet,
        public int $giftPackagingTotalVat,
        public BuyableDto $buyable,
        public Carbon $createdAt,
        public Carbon $updatedAt,
        /** @var DeviceCompactDto[] */
        public array $relatedDevices = [],
        public bool $relatedDevicesConfirmed = false,
        public bool $needsRelatedDevicesCheck = false,
        public ?string $deviceName = null,
        public int $unitPriceNet = 0,
        public bool $giftPackagingIsFree = false,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            cartItemToken: $data['cart_item_token'],
            quantity: (int) ($data['quantity'] ?? 0),
            unitPriceGross: (int) ($data['unit_price_gross'] ?? 0),
            lineTotalGross: (int) ($data['line_total_gross'] ?? 0),
            lineTotalNet: (int) ($data['line_total_net'] ?? 0),
            lineTotalVat: (int) ($data['line_total_vat'] ?? 0),
            giftPackagingId: $data['gift_packaging_id'] ?? null,
            giftPackagingTotalGross: (int) ($data['gift_packaging_total_gross'] ?? 0),
            giftPackagingTotalNet: (int) ($data['gift_packaging_total_net'] ?? 0),
            giftPackagingTotalVat: (int) ($data['gift_packaging_total_vat'] ?? 0),
            buyable: BuyableDto::fromArray($data['buyable']),
            createdAt: Carbon::parse($data['created_at']),
            updatedAt: Carbon::parse($data['updated_at']),
            relatedDevices: array_map(
                DeviceCompactDto::fromArray(...),
                $data['related_devices'] ?? []
            ),
            relatedDevicesConfirmed: (bool) ($data['related_devices_confirmed'] ?? false),
            needsRelatedDevicesCheck: (bool) ($data['needs_related_devices_check'] ?? false),
            deviceName: $data['device_name'] ?? null,
            unitPriceNet: (int) ($data['unit_price_net'] ?? 0),
            giftPackagingIsFree: (bool) ($data['gift_packaging_is_free'] ?? false),
        );
    }
}
