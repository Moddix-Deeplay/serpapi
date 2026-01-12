<?php

declare(strict_types=1);

namespace Moddix\SerpApi;

use Moddix\SerpApi\Enum\SerpApi\Output;
use Moddix\SerpApi\Exception\ApiException;
use Moddix\SerpApi\Exception\NetworkException;
use Moddix\SerpApi\Exception\ServerException;
use Moddix\SerpApi\Dto\SerpApiOptions;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @template T of SearchEngineOptionsInterface
 */
abstract class AbstractSearchClient
{
    protected const BASE_URL = 'https://serpapi.com/search';

    public function __construct(
        protected readonly string $apiKey,
        protected readonly ClientInterface $http,
        protected readonly RequestFactoryInterface $requestFactory,
        protected readonly SearchEngineOptionsInterface $engineOptions,
        protected readonly SerpApiOptions $serpApiOptions
    ) {}

    /**
     * Engine name for SerpApi: 'google', 'bing'
     */
    abstract protected function engine(): string;

    private function buildQuery(array $params): string
    {
        return http_build_query($params, arg_separator: '&', encoding_type: PHP_QUERY_RFC3986);
    }

    public function doRequest(string $q, ?SearchEngineOptionsInterface $engineOptions = null, ?SerpApiOptions $serpApiOptions = null): array|string
    {
        $engOpts = $engineOptions ?? $this->engineOptions;
        $serpOpts = $serpApiOptions ?? $this->serpApiOptions;

        $params = ['q' => $q, 'api_key' => $this->apiKey, 'engine' => $this->engine()] + $engOpts->toArray() + $serpOpts->toArray();

        $url = static::BASE_URL . '?' . $this->buildQuery($params);
        $request = $this->requestFactory->createRequest('GET', $url);

        try {
            $response = $this->http->sendRequest($request);
        } catch (NetworkExceptionInterface $e) {
            throw new NetworkException("Failed connect to SerpApi: " . $e->getMessage(), 0, $e);
        } catch (\Throwable $e) {
            throw new \RuntimeException("Unknown error: " . $e->getMessage(), 0, $e);
        }

        return $this->handleResponse($response, $serpOpts);
    }

    protected function handleResponse(ResponseInterface $response, SerpApiOptions $serpOpts): array|string
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();

        if ($status !== 200) {
            $decoded = null;
            try {
                $decoded = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
            } catch (\Throwable) {
                // ignore
            }
            if (is_array($decoded) && isset($decoded['error'])) {
                throw new ApiException((string)$decoded['error'], (int)($decoded['status'] ?? $status));
            }
            throw new ServerException('HTTP error ' . $status . ' with body: ' . substr($body, 0, 200), $status);
        }

        try {
            $decoded = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            if ($serpOpts->output === Output::json) {
                throw new ApiException("Invalid JSON response");
            }
        }

        if (is_array($decoded) && isset($decoded['error'])) {
            throw new ApiException($decoded['error']);
        }

        if ($serpOpts->output === Output::json) {
            return $decoded;
        }

        return $body;
    }
}

