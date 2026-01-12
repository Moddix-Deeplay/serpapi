<?php

use Moddix\SerpApi\Dto\GoogleSearchOptions;
use Moddix\SerpApi\Dto\SerpApiOptions;
use Moddix\SerpApi\Exception\NetworkException;
use Moddix\SerpApi\GoogleSearchClient;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

class GoogleSearchClientTest extends TestCase
{
    public function testUrl()
    {
        // Arrange: Prepare data and mocks
        $apiKey = 'secret_key_123';
        $query = 'cat & dog'; // Complex query with special characters to check encoding

        $serpOptions = new SerpApiOptions(no_cache: true);
        $engineOptions = new GoogleSearchOptions(gl: 'us');

        // Mocks
        $mockFactory = $this->createMock(RequestFactoryInterface::class);
        $mockRequest = $this->createMock(RequestInterface::class);
        $mockHttpClient = $this->createMock(ClientInterface::class);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockStream = $this->createMock(StreamInterface::class);

        // Stub response
        $mockStream->method('__toString')->willReturn(json_encode([])); // Empty JSON
        $mockResponse->method('getBody')->willReturn($mockStream);
        $mockResponse->method('getStatusCode')->willReturn(200);
        $mockHttpClient->method('sendRequest')->willReturn($mockResponse);

        // Expectation: createRequest should be called once with correct URL and method
        $mockFactory->expects($this->once())
            ->method('createRequest')
            ->with(
                $this->equalTo('GET'),
                $this->callback(function (string $url) use ($apiKey, $query) {
                    // Check host and path
                    if (!str_starts_with($url, 'https://serpapi.com/search?')) {
                        return false;
                    }
                    // Parse query params
                    $queryString = parse_url($url, PHP_URL_QUERY);
                    parse_str($queryString, $params);
                    // Check API key
                    if (($params['api_key'] ?? '') !== $apiKey) return false;
                    // Check engine
                    if (($params['engine'] ?? '') !== 'google') return false;
                    // Check DTO options
                    if (($params['gl'] ?? '') !== 'us') return false;
                    if (($params['no_cache'] ?? '') !== 'true') return false;
                    // Check encoding: should decode to original query
                    if (($params['q'] ?? '') !== $query) return false;
                    return true;
                })
            )
            ->willReturn($mockRequest);

        // Act
        $client = new GoogleSearchClient(
            $apiKey,
            $mockHttpClient,
            $mockFactory,
            $engineOptions,
            $serpOptions
        );
        $client->search($query);
    }

    public function testSearchReturnsArrayOnSuccess()
    {
        // Arrange
        $fakeJsonBody = json_encode([
            'search_metadata' => [
                'status' => 'Success',
            ],
            'organic_results' => [
                [
                    'position' => 1,
                    'title' => 'Pizza - Wikipedia',
                    'link' => 'https://en.wikipedia.org/wiki/Pizza'
                ],
                [
                    'position' => 2,
                    'title' => 'Domino\'s Pizza',
                    'link' => 'https://dominos.com'
                ]
            ]
        ]);

        // Mocks and stubs
        $mockStream = $this->createMock(StreamInterface::class);
        $mockStream->method('__toString')->willReturn($fakeJsonBody);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockResponse->method('getStatusCode')->willReturn(200);
        $mockResponse->method('getBody')->willReturn($mockStream);
        $mockHttpClient = $this->createMock(ClientInterface::class);
        $mockHttpClient->expects($this->once())
            ->method('sendRequest')
            ->willReturn($mockResponse);
        $mockRequest = $this->createMock(RequestInterface::class);
        $mockFactory = $this->createMock(RequestFactoryInterface::class);
        $mockFactory->method('createRequest')->willReturn($mockRequest);

        // Act
        $client = new GoogleSearchClient(
            'dummy_key',
            $mockHttpClient,
            $mockFactory
        );
        $result = $client->search('pizza');

        // Assert
        $this->assertIsArray($result);
        $this->assertArrayHasKey('organic_results', $result);
        $this->assertCount(2, $result['organic_results']);
        $this->assertEquals('Pizza - Wikipedia', $result['organic_results'][0]['title']);
    }

    public function testSearchThrowsExceptionOnApiError()
    {
        // Arrange: Simulate API error in body with HTTP 200
        $errorJson = json_encode([
            'error' => 'Invalid API key. Your account is not active.'
        ]);
        $mockStream = $this->createMock(StreamInterface::class);
        $mockStream->method('__toString')->willReturn($errorJson);
        $mockResponse = $this->createMock(ResponseInterface::class);
        $mockResponse->method('getStatusCode')->willReturn(200);
        $mockResponse->method('getBody')->willReturn($mockStream);
        $mockHttpClient = $this->createMock(ClientInterface::class);
        $mockHttpClient->method('sendRequest')->willReturn($mockResponse);
        $mockFactory = $this->createMock(RequestFactoryInterface::class);
        $mockFactory->method('createRequest')->willReturn($this->createMock(RequestInterface::class));

        // Assert: Exception should be thrown
        $this->expectException(\Moddix\SerpApi\Exception\ApiException::class);
        $this->expectExceptionMessage('Invalid API key');

        // Act
        $client = new GoogleSearchClient(
            'bad_key',
            $mockHttpClient,
            $mockFactory
        );
        $client->search('pizza');
    }

    public function testSearchWrapsNetworkError()
    {
        // Arrange: Simulate PSR network exception
        $psrNetworkException = $this->createMock(NetworkExceptionInterface::class);
        $mockHttpClient = $this->createMock(ClientInterface::class);
        $mockHttpClient->expects($this->once())
            ->method('sendRequest')
            ->willThrowException($psrNetworkException);
        $mockRequest = $this->createMock(RequestInterface::class);
        $mockFactory = $this->createMock(RequestFactoryInterface::class);
        $mockFactory->method('createRequest')->willReturn($mockRequest);

        // Assert: Should throw custom NetworkException
        $this->expectException(NetworkException::class);
        $this->expectExceptionMessage('Failed connect to SerpApi');

        // Act
        $client = new GoogleSearchClient(
            'key',
            $mockHttpClient,
            $mockFactory
        );

        $client->search('test');
    }
}
