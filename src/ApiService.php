<?php

namespace KeihartOnline\JouwHoesjeApi;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use KeihartOnline\JouwHoesjeApi\Dto\BrandDto;
use KeihartOnline\JouwHoesjeApi\Dto\CartDto;
use KeihartOnline\JouwHoesjeApi\Dto\ContentPageDto;
use KeihartOnline\JouwHoesjeApi\Dto\CreatedCustomDesignDto;
use KeihartOnline\JouwHoesjeApi\Dto\CustomDesignDto;
use KeihartOnline\JouwHoesjeApi\Dto\CustomDesignFeedItemDto;
use KeihartOnline\JouwHoesjeApi\Dto\CustomDesignInfoDto;
use KeihartOnline\JouwHoesjeApi\Dto\DesignCollectionCompactDto;
use KeihartOnline\JouwHoesjeApi\Dto\DesignCollectionDto;
use KeihartOnline\JouwHoesjeApi\Dto\DeviceDto;
use KeihartOnline\JouwHoesjeApi\Dto\DocumentVersionDto;
use KeihartOnline\JouwHoesjeApi\Dto\FilterDto;
use KeihartOnline\JouwHoesjeApi\Dto\FontDto;
use KeihartOnline\JouwHoesjeApi\Dto\OrderDto;
use KeihartOnline\JouwHoesjeApi\Dto\PaymentAttemptDto;
use KeihartOnline\JouwHoesjeApi\Dto\QuestionDto;
use KeihartOnline\JouwHoesjeApi\Dto\QuestionGroupDto;
use KeihartOnline\JouwHoesjeApi\Dto\ResultCompactDto;
use KeihartOnline\JouwHoesjeApi\Dto\ResultDeviceDto;
use KeihartOnline\JouwHoesjeApi\Dto\ResultDto;
use KeihartOnline\JouwHoesjeApi\Dto\ReturnableItemDto;
use KeihartOnline\JouwHoesjeApi\Dto\ReturnRequestDto;
use KeihartOnline\JouwHoesjeApi\Dto\ShippingRuleDto;
use KeihartOnline\JouwHoesjeApi\Dto\ShopDto;
use KeihartOnline\JouwHoesjeApi\Dto\StickerTextureDto;
use KeihartOnline\JouwHoesjeApi\Enums\ContentPageTypeEnum;
use KeihartOnline\JouwHoesjeApi\Enums\CustomDesignModeEnum;
use KeihartOnline\JouwHoesjeApi\Enums\FilterEnum;
use KeihartOnline\JouwHoesjeApi\Enums\ProductTypeEnum;
use KeihartOnline\JouwHoesjeApi\Enums\VatNumberStatusEnum;
use KeihartOnline\JouwHoesjeApi\Exceptions\ApiException;
use KeihartOnline\JouwHoesjeApi\Exceptions\BuyableNotFoundException;
use Throwable;

readonly class ApiService
{
    public function __construct(
        private ApiClient $client,
        Request $request,
    ) {
        $this->client->setCartToken($request->cookie('cart_token'));
        $this->client->setOrderToken($request->cookie('order_token'));
        $this->client->setAttribution($request->cookie('attribution'));
    }

    /**
     * @throws Throwable
     */
    public function getShop(): ShopDto
    {
        $response = $this->client->get('/shop');

        if ($response->successful()) {
            return ShopDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen geldige shop gevonden.');
    }

    /**
     * @param  int[]  $collectionIds
     * @return DesignCollectionCompactDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getDesignCollections(
        array $collectionIds = [],
        bool $onlyParents = false,
        ?string $brandSlug = null,
    ): array {
        $response = $this->client->get('/design-collections', array_filter([
            'collection_id' => $collectionIds,
            'only_parents' => $onlyParents,
            'brand_slug' => $brandSlug,
        ]));

        if ($response->successful()) {
            return array_map(
                fn (array $record) => DesignCollectionCompactDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Geen design collecties gevonden.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getDesignCollection(string $slug): DesignCollectionDto
    {
        $response = $this->client->get('/design-collections/'.$slug);

        if ($response->successful()) {
            return DesignCollectionDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen geldige design collectie gevonden.');
    }

    /**
     * @return StickerTextureDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getStickerTextures(): array
    {
        $response = $this->client->get('/sticker-textures');

        if ($response->successful()) {
            return array_map(
                fn (array $record) => StickerTextureDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Geen stickertexturen gevonden.');
    }

    /**
     * @return FontDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getFonts(): array
    {
        $response = $this->client->get('/fonts');

        if ($response->successful()) {
            return array_map(
                fn (array $record) => FontDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Geen fonts gevonden.');
    }

    /**
     * Zwarte letters op transparant als PNG, de website kleurt hem in.
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getTextPreview(int $fontId, string $text): string
    {
        $response = $this->client->get('/custom-design-texts/preview', ['font' => $fontId, 'text' => $text]);

        if ($response->successful()) {
            return $response->body();
        }

        throw new ApiException('Geen tekstvoorbeeld gevonden.');
    }

    /**
     * @param  bool|null  $popularDevicesOnly  Deprecated, use $topModelsOrder
     * @return BrandDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getBrands(
        ?int $devicesLimit = null,
        ?bool $withImage = null,
        ?bool $topModelsOrder = null,
        ?bool $popularDevicesOnly = null,
    ): array {
        $response = $this->client->get('/brands', array_filter([
            'devices_limit' => $devicesLimit,
            'with_image' => $withImage,
            'top_models_order' => $topModelsOrder ?? $popularDevicesOnly,
        ]));

        if ($response->successful()) {
            return array_map(
                fn (array $record) => BrandDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Geen merken gevonden.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getBrand(
        string $slug,
        ?int $devicesLimit = null,
        ?bool $withImage = null,
    ): BrandDto {
        $response = $this->client->get('/brands/'.$slug, array_filter([
            'devices_limit' => $devicesLimit,
            'with_image' => $withImage,
        ]));

        if ($response->successful()) {
            return BrandDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen geldig merk gevonden.');
    }

    /**
     * @return DeviceDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getTopDevices(
        int $limit = 10,
        int $perBrand = 2,
        ?string $brand = null,
        ?bool $customizable = null,
    ): array {
        $response = $this->client->get('/devices/top', array_filter([
            'limit' => $limit,
            'per_brand' => $perBrand,
            'brand' => $brand,
            'customizable' => $customizable,
        ], fn ($value) => $value !== null));

        if (! $response->successful()) {
            throw new ApiException('Top devices ophalen mislukte.');
        }

        return array_map(
            fn (array $record) => DeviceDto::fromArray($record),
            $response->json()['data'] ?? []
        );
    }

    /**
     * @return DeviceDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getDevices(
        string $query,
        int $limit = 10,
    ): array {
        $query = array_filter([
            'query' => $query,
            'limit' => $limit,
        ]);

        $response = $this->client->get('/devices', $query);

        if (! $response->successful()) {
            throw new ApiException('Devices ophalen mislukte.');
        }

        $payload = $response->json();

        return array_map(
            fn (array $record) => DeviceDto::fromArray($record),
            $payload['data'] ?? []
        );
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getDevice(string $slug): DeviceDto
    {
        $response = $this->client->get('/devices/'.$slug);

        if ($response->successful()) {
            return DeviceDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen geldige shop gevonden.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getResults(
        int $perPage = 15,
        ?int $page = null,
        array $hardFilters = [],
        array $softFilters = [],
        bool $withDescription = false,
    ): LengthAwarePaginator {
        $query = array_filter([
            'per_page' => $perPage,
            'page' => $page,
            'hard_filters' => $hardFilters,
            'soft_filters' => $softFilters,
            'with_description' => (int) $withDescription,
        ]);

        $response = $this->client->get('/results', $query);

        if (! $response->successful()) {
            throw new ApiException('Resultaten ophalen mislukte.');
        }

        $payload = $response->json();
        $items = array_map(
            fn (array $record) => ResultCompactDto::fromArray($record),
            $payload['data'] ?? []
        );

        $currentPage = data_get($payload, 'meta.current_page', $page ?? 1);
        $perPage = (int) data_get($payload, 'meta.per_page', $perPage);
        $total = (int) data_get($payload, 'meta.total', count($items));

        return new LengthAwarePaginator(
            items: $items,
            total: $total,
            perPage: $perPage,
            currentPage: $currentPage,
        );
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getResult(string $slug): ResultDto
    {
        $response = $this->client->get('/results/'.$slug);

        if ($response->successful()) {
            return ResultDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen geldige cover gevonden.');
    }

    /**
     * @return ResultDeviceDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getResultDevices(string $slug): array
    {
        $response = $this->client->get('/results/'.$slug.'/devices');

        if (! $response->successful()) {
            throw new ApiException('Devices ophalen mislukte.');
        }

        return array_map(
            fn (array $record) => ResultDeviceDto::fromArray($record),
            $response->json()['data']
        );
    }

    /**
     * @param  FilterEnum[]  $filters
     * @return FilterDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getFilters(
        array $filters = [],
        array $hardFilters = [],
    ): array {
        $response = $this->client->get('/filters', array_filter([
            'filters' => $filters,
            'hard_filters' => $hardFilters,
        ]));

        if ($response->successful()) {
            return array_map(
                fn (array $record) => FilterDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Geen filters gevonden.');
    }

    /**
     * Alle toestellen met een ontwerphoesje, met laagste prijs en eerste afbeelding.
     *
     * @return CustomDesignFeedItemDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getCustomDesignFeedItems(): array
    {
        $response = $this->client->get('/custom-designs/feed');

        if ($response->successful()) {
            return array_map(
                fn (array $record) => CustomDesignFeedItemDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Geen custom design feed items gevonden.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getCustomDesignInfo(string $slug): CustomDesignInfoDto
    {
        $response = $this->client->get('/custom-designs/info/'.$slug);

        if ($response->successful()) {
            return CustomDesignInfoDto::fromArray($response->json()['data']);
        }

        throw new ApiException(
            sprintf('Geen custom design info gevonden voor %s', $slug)
        );
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getCart(): CartDto
    {
        $response = $this->client->get('/cart');

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen cart teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function addToCart(
        ProductTypeEnum $productType,
        string $articleNumber,
    ): CartDto {
        $response = $this->client
            ->throwError(false)
            ->post('/cart/add', [
                'product_type' => $productType,
                'article_number' => $articleNumber,
            ]);

        if ($response->status() === 404) {
            throw new BuyableNotFoundException;
        }

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen cart teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function deleteFromCart(
        string $cartItemToken,
    ): CartDto {
        $response = $this->client
            ->post('/cart/delete', [
                'cart_item_token' => $cartItemToken,
            ]);

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen cart teruggegeven.');
    }

    /**
     * @param  string[]  $cartItemTokens
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function confirmRelatedDevices(array $cartItemTokens): CartDto
    {
        $response = $this->client
            ->post('/cart/confirm-related-devices', [
                'cart_item_tokens' => array_values($cartItemTokens),
            ]);

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen cart teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function updateCartItem(
        string $cartItemToken,
        array $payload,
    ): CartDto {
        $response = $this->client
            ->post('/cart/update', [
                'cart_item_token' => $cartItemToken,
                ...$payload,
            ]);

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen cart teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function updateShippingInformation(
        array $payload,
    ): CartDto {
        // Valideert een btw-nummer bij VIES (backend-timeout 15s), dus ruimer dan de standaard.
        $response = $this->client
            ->setTimeout(20)
            ->post('/shipping/update-information', $payload);

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen cart teruggegeven.');
    }

    /**
     * @return ShippingRuleDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getShippingRules(
        int $suggestedRetailPrice,
        int $grams = 0,
    ): array {
        $response = $this->client
            ->get('/shipping/shipping-rules', [
                'suggested_retail_price' => $suggestedRetailPrice,
                'grams' => $grams,
            ]);

        if ($response->successful()) {
            return array_map(
                fn (array $record) => ShippingRuleDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Geen shipping rules teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function updateVatNumber(
        string $vatNumber,
    ): CartDto|VatNumberStatusEnum {
        $response = $this->client
            ->throwError(false)
            ->post('/shipping/update-vat-number', [
                'vat_number' => $vatNumber,
            ]);

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        $status = $response->json('status');

        return VatNumberStatusEnum::tryFrom($status)
            ?? VatNumberStatusEnum::SERVER_ERROR;
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function removeVatNumber(): CartDto
    {
        $response = $this->client
            ->throwError(false)
            ->post('/shipping/remove-vat-number');

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen cart teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function setShippingRule(
        int $shippingRuleId,
    ): CartDto {
        $response = $this->client
            ->post('/shipping/set-shipping-rule', [
                'id' => $shippingRuleId,
            ]);

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen cart teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function createCustomDesign(
        string $sku,
        string $device,
    ): CreatedCustomDesignDto {
        $response = $this->client
            ->get('/custom-designs/create', [
                'sku' => $sku,
                'device' => $device,
            ]);

        if ($response->successful()) {
            return CreatedCustomDesignDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen custom design data teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function reopenCustomDesign(
        string $customDesignToken,
    ): CustomDesignDto {
        $response = $this->client
            ->post(sprintf('/custom-designs/%s/reopen', $customDesignToken));

        if ($response->successful()) {
            return CustomDesignDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen custom design data teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getCustomDesign(
        string $customDesignToken,
    ): CustomDesignDto {
        $response = $this->client
            ->get(sprintf('/custom-designs/%s', $customDesignToken));

        if ($response->successful()) {
            return CustomDesignDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen custom design teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function setColourForCustomDesign(
        string $customDesignToken,
        string $sku
    ): bool {
        $response = $this->client
            ->post(sprintf('/custom-designs/%s/set-colour', $customDesignToken), [
                'sku' => $sku,
            ]);

        if ($response->successful()) {
            return true;
        }

        return false;
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function setModeForCustomDesign(
        string $customDesignToken,
        CustomDesignModeEnum $mode
    ): bool {
        $response = $this->client
            ->post(sprintf('/custom-designs/%s/set-mode', $customDesignToken), [
                'mode' => $mode->value,
            ]);

        return $response->successful();
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function uploadForCustomDesign(
        string $customDesignToken,
        UploadedFile $file,
        ?int $originalWidth = null,
        ?int $originalHeight = null
    ): bool {
        $response = $this->client
            ->setAttachment($file)
            ->setTimeout(30)
            ->post(sprintf('/custom-designs/%s/upload', $customDesignToken), array_filter([
                'original_width' => $originalWidth,
                'original_height' => $originalHeight,
            ]));

        if ($response->successful()) {
            return true;
        }

        return false;
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function selectUploadForCustomDesign(
        string $customDesignToken,
        int $uploadId
    ): bool {
        $response = $this->client
            ->put(
                sprintf('/custom-designs/%s/upload', $customDesignToken),
                ['upload_id' => $uploadId]
            );

        return $response->successful();
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function deleteUploadForCustomDesign(
        string $customDesignToken
    ): bool {
        $response = $this->client
            ->delete(
                sprintf('/custom-designs/%s/upload', $customDesignToken)
            );

        if ($response->successful()) {
            return true;
        }

        return false;
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function setSettingsForCustomDesign(
        string $customDesignToken,
        array $settings
    ): bool {
        $response = $this->client
            ->post(sprintf('/custom-designs/%s/settings', $customDesignToken), $settings);

        if ($response->successful()) {
            return true;
        }

        return false;
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function addCustomDesignToCart(
        string $customDesignToken
    ): CartDto {
        $response = $this->client
            ->throwError(false)
            ->setTimeout(30)
            ->post(sprintf('/custom-designs/%s/add-to-cart', $customDesignToken));

        if ($response->successful()) {
            return CartDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Custom design toevoegen aan cart mislukt.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function createPaymentAttempt(
        string $returnUrl
    ): PaymentAttemptDto {
        $response = $this->client
            ->setTimeout(30)
            ->post('/payment-attempts', [
                'return_url' => $returnUrl,
            ]);

        if ($response->successful()) {
            return PaymentAttemptDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Payment attempt maken mislukt.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getPaymentAttempt(
        string $uuid
    ): PaymentAttemptDto {
        $response = $this->client
            ->get('/payment-attempts', [
                'uuid' => $uuid,
            ]);

        if ($response->successful()) {
            return PaymentAttemptDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Payment attempt niet gevonden.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getOrderToken(
        string $email,
        string $orderNumber
    ): ?string {
        $response = $this->client->post('/order/token', [
            'email' => $email,
            'order_number' => $orderNumber,
        ]);

        if ($response->successful()) {
            return $response->json()['order_token'] ?? null;
        }

        return null;
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getOrder(): OrderDto
    {
        $response = $this->client->get('/order');

        if ($response->successful()) {
            return OrderDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen order teruggegeven.');
    }

    /**
     * Returns the raw PDF contents, or null when no PDF is available (yet).
     *
     * @throws Throwable
     */
    public function getOrderInvoicePdf(): ?string
    {
        return $this->getInvoicePdf('/order/invoice');
    }

    /**
     * Returns the raw PDF contents, or null when no PDF is available (yet).
     *
     * @throws Throwable
     */
    public function getReturnRequestInvoicePdf(string $returnRequestNumber): ?string
    {
        return $this->getInvoicePdf('/return-requests/'.$returnRequestNumber.'/invoice');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getReturnableItemsForOrder(): array
    {
        $response = $this->client->get('/order/returnable-items');

        if ($response->successful()) {
            return array_map(
                fn (array $record) => ReturnableItemDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Unable to get returnable items for order.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getReturnRequest(string $returnRequestNumber): ReturnRequestDto
    {
        $response = $this->client->get('/return-requests/'.$returnRequestNumber);

        if ($response->successful()) {
            return ReturnRequestDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen return request teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function createReturnRequest(array $payload): ReturnRequestDto
    {
        $response = $this->client->post('/return-requests', $payload);

        if ($response->successful()) {
            return ReturnRequestDto::fromArray($response->json()['data']);
        }

        throw new ApiException('Geen return request teruggegeven.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function cancelReturnRequest(string $returnRequestNumber): bool
    {
        $response = $this->client->delete('/return-requests/'.$returnRequestNumber);

        if ($response->successful()) {
            return true;
        }

        return false;
    }

    /**
     * @return QuestionDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getQuestions(
        array $tags = [],
    ): array {
        $response = $this->client->get('/questions', array_filter([
            'tags' => $tags,
        ]));

        if ($response->successful()) {
            return array_map(
                fn (array $record) => QuestionDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Geen vragen gevonden.');
    }

    /**
     * @return QuestionGroupDto[]
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getQuestionsGrouped(): array
    {
        $response = $this->client->get('/questions-grouped');

        if ($response->successful()) {
            return array_map(
                fn (array $record) => QuestionGroupDto::fromArray($record),
                $response->json()['data']
            );
        }

        throw new ApiException('Geen vragen gevonden.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getDocument(string $slug): ?DocumentVersionDto
    {
        $response = $this->client
            ->throwError(false)
            ->get('/documents/'.$slug);

        if ($response->successful()) {
            return DocumentVersionDto::fromArray($response->json()['data']);
        }

        if ($response->status() === 404) {
            return null;
        }

        throw new ApiException('Geen document teruggekregen.');
    }

    /**
     * Null zolang de pagina niet vertaald is voor de taal van de shop.
     *
     * @throws ApiException
     * @throws Throwable
     */
    public function getContentPage(ContentPageTypeEnum $type): ?ContentPageDto
    {
        $response = $this->client
            ->throwError(false)
            ->get('/content-pages/'.$type->value);

        if ($response->successful()) {
            return ContentPageDto::fromArray($response->json()['data']);
        }

        if ($response->status() === 404) {
            return null;
        }

        throw new ApiException('Geen contentpagina teruggekregen.');
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function postContact(
        array $payload,
    ): bool {
        $response = $this->client
            ->setTimeout(15)
            ->post('/contacts', array_filter($payload));

        if ($response->successful()) {
            return true;
        }

        return false;
    }

    /**
     * @throws ApiException
     * @throws Throwable
     */
    public function getCacheManifest(): array
    {
        $response = $this->client
            ->setTimeout(5)
            ->get('/cache-manifest');

        if ($response->successful()) {
            return $response->json();
        }

        throw new ApiException('Fout tijdens ophalen van cache manifest.');
    }

    /**
     * @throws Throwable
     */
    private function getInvoicePdf(string $endpoint): ?string
    {
        $response = $this->client
            ->throwError(false)
            ->get($endpoint);

        $this->client->throwError();

        if ($response->status() === 404) {
            return null;
        }

        if ($response->successful()) {
            return $response->body();
        }

        throw new ApiException('Factuur kon niet worden opgehaald.');
    }
}
