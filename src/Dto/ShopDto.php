<?php

namespace KeihartOnline\JouwHoesjeApi\Dto;

final readonly class ShopDto
{
    /**
     * @param  PaymentMethodDto[]  $allPaymentMethods
     * @param  PaymentMethodDto[]  $primaryPaymentMethods
     * @param  CountryDto[]  $countries
     * @param  HostnameDto[]  $hostnames
     * @param  array<int, array{cutoff: string, delivery_first: ?string, delivery_last: ?string}>  $upcomingCutoffs
     */
    public function __construct(
        public int $shopId,
        public string $name,
        public string $nameWithTld,
        public string $slug,
        public string $fqdn,
        public string $locale,
        public string $countryCode,
        public string $dialCode,
        public int $returnDays,
        public int $returnPrice,
        public string $cutoffTime,
        public string $cutoffTimeRaw,
        public CountryDto $country,
        public CompanyDetailsDto $company,
        public bool $reviewsEnabled,
        public ?string $kiyohLocationId,
        public ?string $kiyohTenantId,
        public ?KiyohAverageDto $kiyohAverage,
        public array $countries = [],
        public array $hostnames = [],
        public array $allPaymentMethods = [],
        public array $primaryPaymentMethods = [],
        public ?string $bannerText = null,
        public ?string $bannerTerms = null,
        public array $upcomingCutoffs = [],
        public ?int $designPriceFrom = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            shopId: $data['shop_id'],
            name: $data['name'],
            nameWithTld: $data['name_with_tld'],
            slug: $data['slug'],
            fqdn: $data['fqdn'],
            locale: $data['locale'],
            countryCode: $data['country_code'],
            dialCode: $data['dial_code'],
            returnDays: $data['return_days'],
            returnPrice: $data['return_price'],
            cutoffTime: $data['cutoff_time'],
            cutoffTimeRaw: $data['cutoff_time_raw'],
            country: CountryDto::fromArray($data['country']),
            company: CompanyDetailsDto::fromArray($data['company']),
            reviewsEnabled: $data['reviews_enabled'],
            kiyohLocationId: $data['kiyoh_location_id'] ?? null,
            kiyohTenantId: $data['kiyoh_tenant_id'] ?? null,
            kiyohAverage: isset($data['kiyoh_average'])
                ? KiyohAverageDto::fromArray($data['kiyoh_average'])
                : null,
            countries: (function () use ($data) {
                $countries = array_map(
                    fn (array $countryData) => CountryDto::fromArray($countryData),
                    $data['countries']
                );
                usort($countries, fn ($a, $b) => $a->name <=> $b->name);

                return $countries;
            })(),
            hostnames: array_map(
                fn (array $hostnameData) => HostnameDto::fromArray($hostnameData),
                $data['hostnames'] ?? []
            ),
            allPaymentMethods: array_map(
                fn (array $paymentMethod) => PaymentMethodDto::fromArray($paymentMethod),
                $data['all_payment_methods'] ?? []
            ),
            primaryPaymentMethods: array_map(
                fn (array $paymentMethod) => PaymentMethodDto::fromArray($paymentMethod),
                $data['primary_payment_methods'] ?? []
            ),
            bannerText: $data['banner_text'] ?? null,
            bannerTerms: $data['banner_terms'] ?? null,
            upcomingCutoffs: $data['upcoming_cutoffs'] ?? [],
            designPriceFrom: $data['design_price_from'] ?? null,
        );
    }
}
