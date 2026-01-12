<?php

declare(strict_types=1);

namespace Moddix\SerpApi\Dto;

use Moddix\SerpApi\Enum\SerpApi\Device;
use Moddix\SerpApi\Enum\SerpApi\Output;
use Moddix\SerpApi\Exception\ValidationException;

final readonly class SerpApiOptions
{
    /**
     * Parameter defines the final output you want.
     * Can be set to json (default) to get a structured JSON of the results,
     * or html to get the raw HTML retrieved.
     * @var Output
     */
    public Output $output;

    /**
     * Parameter defines the device to use to get the results.
     * It can be set to desktop (default) to use a regular browser,
     * tablet to use a tablet browser (currently using iPads),
     * or mobile to use a mobile browser.
     * @var Device
     */
    public Device $device;

    /**
     * Parameter will force SerpApi to fetch the Google results even if a cached version is already present.
     * A cache is served only if the query and all parameters are exactly the same. Cache expires after 1h.
     * Cached searches are free and are not counted towards your monthly searches.
     * It can be set to false (default) to allow results from the cache, or true to disallow results from the cache.
     * no_cache and async parameters should not be used together.
     * @var bool
     */
    public bool $no_cache;

    /**
     * Parameter defines the way you want to submit your search to SerpApi.
     * It can be set to false (default) to open an HTTP connection and keep it open until results are returned,
     * or true to submit your search and retrieve results later via the Searches Archive API.
     * async and no_cache parameters should not be used together. async should not be used on accounts with
     * Ludicrous Speed enabled.
     * @var bool
     */
    public bool $async;

    /**
     * Enterprise only. Enables ZeroTrace mode. It can be set to false (default) or true.
     * Enabling this mode skips storing search parameters, search files, and search metadata on SerpApi servers.
     * This may make debugging more difficult.
     * @var bool
     */
    public bool $zero_trace;

    /**
     * Parameter defines the fields you want to restrict in the outputs for smaller, faster responses.
     * See JSON Restrictor for more details.
     * Only applicable when output=json.
     * @var string|null
     */
    public ?string $json_restrictor;

    public function __construct(
        Output $output = Output::json,
        Device $device = Device::desktop,
        bool $no_cache = false,
        bool $async = false,
        bool $zero_trace = false,
        ?string $json_restrictor = null
    ) {
        if ($async && $no_cache) {
            throw new ValidationException('Options async and no_cache are mutually exclusive');
        }
        if ($output === Output::html && $json_restrictor !== null) {
            throw new ValidationException('json_restrictor is only valid when output=json');
        }

        $this->output = $output;
        $this->device = $device;
        $this->no_cache = $no_cache;
        $this->async = $async;
        $this->zero_trace = $zero_trace;
        $this->json_restrictor = $json_restrictor;
    }

    public static function defaults(): self
    {
        return new self();
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        $params = [
            'output' => $this->output->value,
            'device' => $this->device->value,
            'no_cache' => $this->no_cache ? 'true' : 'false',
            'async' => $this->async ? 'true' : 'false',
            'zero_trace' => $this->zero_trace ? 'true' : 'false',
        ];

        if ($this->output === Output::json && $this->json_restrictor !== null) {
            $params['json_restrictor'] = $this->json_restrictor;
        }

        return $params;
    }
}
