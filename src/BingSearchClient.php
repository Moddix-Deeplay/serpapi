<?php

declare(strict_types=1);

namespace Moddix\SerpApi;

use Moddix\SerpApi\Dto\BingSearchOptions;
use Moddix\SerpApi\Dto\SerpApiOptions;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

/**
 * @extends AbstractSearchClient<BingSearchClient>
 */
class BingSearchClient extends AbstractSearchClient
{
    public function __construct(
        string $apiKey,
        ClientInterface $http,
        RequestFactoryInterface $requestFactory,
        BingSearchOptions $engineOptions = new BingSearchOptions(),
        SerpApiOptions $serpApiOptions = new SerpApiOptions()
    ) {
        parent::__construct($apiKey, $http, $requestFactory, $engineOptions, $serpApiOptions);
    }

    protected function engine(): string
    {
        return 'bing';
    }

    public function search(string $q, ?BingSearchOptions $engineOptions = null, ?SerpApiOptions $serpApiOptions = null): array|string
    {
        return $this->doRequest($q, $engineOptions, $serpApiOptions);
    }
}
