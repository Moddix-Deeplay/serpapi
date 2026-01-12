<?php

declare(strict_types=1);

namespace Moddix\SerpApi;

use Moddix\SerpApi\Dto\GoogleSearchOptions;
use Moddix\SerpApi\Dto\SerpApiOptions;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

/**
 * @extends AbstractSearchClient<GoogleSearchOptions>
 */
class GoogleSearchClient extends AbstractSearchClient
{
    public function __construct(
        string $apiKey,
        ClientInterface $http,
        RequestFactoryInterface $requestFactory,
        GoogleSearchOptions $engineOptions = new GoogleSearchOptions(),
        SerpApiOptions $serpApiOptions = new SerpApiOptions()
    ) {
        parent::__construct($apiKey, $http, $requestFactory, $engineOptions, $serpApiOptions);
    }

    protected function engine(): string
    {
        return 'google';
    }

    public function search(string $q, ?GoogleSearchOptions $engineOptions = null, ?SerpApiOptions $serpApiOptions = null): array|string
    {
        return $this->doRequest($q, $engineOptions, $serpApiOptions);
    }
}
