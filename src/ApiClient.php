<?php

namespace KeihartOnline\JouwHoesjeApi;

use Exception;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use KeihartOnline\JouwHoesjeApi\Contracts\TokenResolverInterface;
use KeihartOnline\JouwHoesjeApi\Exceptions\ApiException;
use KeihartOnline\JouwHoesjeApi\Exceptions\CartLockedException;
use Throwable;

class ApiClient
{
    private ?string $cartToken = null;

    private ?string $orderToken = null;

    private ?string $attribution = null;

    private bool $throwError = true;

    private ?UploadedFile $file = null;

    /** Timeout voor de eerstvolgende request; wordt daarna gereset. */
    private ?int $timeout = null;

    public function __construct(
        private TokenResolverInterface $tokenResolver
    ) {}

    /**
     * @throws Throwable
     */
    public function get(string $endpoint, array $query = []): Response
    {
        return $this->request('get', $endpoint, $query);
    }

    /**
     * @throws Throwable
     */
    public function post(string $endpoint, array $data = []): Response
    {
        return $this->request('post', $endpoint, $data);
    }

    /**
     * @throws Throwable
     */
    public function put(string $endpoint, array $data = []): Response
    {
        return $this->request('put', $endpoint, $data);
    }

    /**
     * @throws Throwable
     */
    public function delete(string $endpoint): Response
    {
        return $this->request('delete', $endpoint);
    }

    /**
     * @throws Throwable
     */
    private function request(string $method, string $endpoint, array $data = []): Response
    {
        try {
            $response = $this->client()->$method($endpoint, $data);

            // Een cart met een betaling in uitvoering is bevroren. Ook voor aanroepen
            // zonder throwError, anders ziet de applicatie alleen een algemene fout.
            if ($response->status() === 409 && $response->json('message') === 'cart_locked') {
                throw new CartLockedException;
            }

            return $response->throwIf($this->throwError);
        } catch (Throwable $e) {
            if ($e instanceof CartLockedException) {
                throw $e;
            }

            // Een onbekende slug is geen fout; de applicatie bepaalt zelf of ze dit logt
            if ($e instanceof RequestException && $e->response->status() === 404) {
                throw $e;
            }

            // Geen data of querystring: daar staan klantgegevens in
            Log::error(preg_replace('/\?\S*/', '', "API {$method} error: {$e->getMessage()}"), [
                'endpoint' => Str::before($endpoint, '?'),
            ]);

            throw $e;
        }
    }

    public function setCartToken(?string $cartToken = null): void
    {
        $this->cartToken = $cartToken;
    }

    public function setOrderToken(?string $orderToken = null): void
    {
        $this->orderToken = $orderToken;
    }

    public function setAttribution(?string $attribution = null): void
    {
        $this->attribution = $attribution;
    }

    public function throwError(bool $value = true): self
    {
        $this->throwError = $value;

        return $this;
    }

    /**
     * @throws ApiException
     */
    protected function getToken(): string
    {
        $token = $this->tokenResolver->resolveToken();

        if (! $token) {
            throw new ApiException('Geen geldig API-token gevonden');
        }

        return $token;
    }

    public function setAttachment(UploadedFile $file): self
    {
        $this->file = $file;

        return $this;
    }

    public function setTimeout(int $timeout): self
    {
        $this->timeout = $timeout;

        return $this;
    }

    /**
     * Connect- en totale timeout komen uit de Http-defaults van de applicatie
     * (Http::globalOptions); alleen setTimeout() overschrijft die voor één request.
     *
     * @throws Exception
     */
    private function client(): PendingRequest
    {
        $timeout = $this->timeout;
        $this->timeout = null;

        return Http::withToken($this->getToken())
            ->when(
                $this->cartToken !== null,
                fn ($client) => $client->withHeader(
                    'X-Cart-Token',
                    $this->cartToken
                )
            )
            ->when(
                $this->orderToken !== null,
                fn ($client) => $client->withHeader(
                    'X-Order-Token',
                    $this->orderToken
                )
            )
            ->when(
                $this->attribution !== null,
                fn ($client) => $client->withHeader(
                    'X-Attribution',
                    base64_encode($this->attribution)
                )
            )
            ->when(
                $timeout !== null,
                fn ($client) => $client->timeout($timeout)
            )
            ->when(
                isset($this->file),
                function ($client) {
                    $file = $this->file;
                    $this->file = null;

                    return $client->attach(
                        'file',
                        $file->get(),
                        $file->getClientOriginalName(),
                        [
                            'Content-Type' => $file->getMimeType(),
                        ]
                    );
                }
            )
            ->baseUrl(config('jouwhoesje-api.base_url'))
            ->acceptJson();
    }
}
