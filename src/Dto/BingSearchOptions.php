<?php

declare(strict_types=1);

namespace Moddix\SerpApi\Dto;

use Moddix\SerpApi\Enum\Bing\SafeSearch;
use Moddix\SerpApi\Exception\ValidationException;
use Moddix\SerpApi\SearchEngineOptionsInterface;

final readonly class BingSearchOptions implements SearchEngineOptionsInterface
{
    // Geographic Location
    /**
     * Defines where you want the search to originate. If several locations match the requested location,
     * the most popular one will be chosen. For precise control, use /locations.json API.
     * Recommended to specify at the city level to simulate a real user’s search.
     * @var string|null
     */
    public ?string $location;

    /**
     * GPS latitude for the search origin.
     * @var float|null
     */
    public ?float $lat;

    /**
     * GPS longitude for the search origin.
     * @var float|null
     */
    public ?float $lon;

    /**
     * Market where the results come from (e.g., en-US). Format: <language code>-<country code> (case-insensitive).
     * Mutually exclusive with cc. If known, you are encouraged to always specify the market.
     * @var string|null
     */
    public ?string $mkt;

    // Localization
    /**
     * Country to search from. Two-character ISO 3166-1 code (e.g., us, de, gb).
     * Mutually exclusive with mkt.
     * @var string|null
     */
    public ?string $cc;

    // Pagination
    /**
     * Controls the offset of the organic results. Defaults to 1.
     * Example: first=10 moves the 10th organic result to the first position.
     * @var int|null
     */
    public ?int $first;

    // Advanced Filters
    /**
     * Level of filtering for adult content: Off (allow adult text/images/videos),
     * Moderate (adult text allowed, but not images/videos), Strict (no adult content).
     * Defaults to Moderate.
     * @var SafeSearch|null
     */
    public ?SafeSearch $safeSearch;

    /**
     * Complex filtering options parameter. Values can be constructed by using Bing search and copying the
     * filters query parameter (e.g., date ranges like ez5_18169_18230 or display filters with ufn, sid, catguid, etc.).
     * @var string|null
     */
    public ?string $filters;

    public function __construct(
        ?string $location = null,
        ?float $lat = null,
        ?float $lon = null,
        ?string $mkt = null,
        ?string $cc = null,
        ?int $first = null,
        ?SafeSearch $safeSearch = null,
        ?string $filters = null,
    ) {
        if ($mkt !== null && $cc !== null) {
            throw new ValidationException('Parameters mkt and cc are mutually exclusive');
        }
        if ($cc !== null && strlen($cc) !== 2) {
            throw new ValidationException('cc must be a 2-letter ISO 3166-1 code');
        }

        $this->location = $location;
        $this->lat = $lat;
        $this->lon = $lon;
        $this->mkt = $mkt;
        $this->cc = $cc;
        $this->first = $first;
        $this->safeSearch = $safeSearch;
        $this->filters = $filters;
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
        $params = [];
        $map = [
            'location' => $this->location,
            'mkt' => $this->mkt,
            'cc' => $this->cc,
            'filters' => $this->filters,
        ];
        foreach ($map as $k => $v) {
            if ($v !== null) {
                $params[$k] = (string)$v;
            }
        }

        if ($this->lat !== null) {
            $params['lat'] = (string)$this->lat;
        }
        if ($this->lon !== null) {
            $params['lon'] = (string)$this->lon;
        }
        if ($this->first !== null) {
            $params['first'] = (string)$this->first;
        }
        if ($this->safeSearch !== null) {
            $params['safeSearch'] = $this->safeSearch->value;
        }

        return $params;
    }
}
