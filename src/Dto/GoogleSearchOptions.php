<?php

declare(strict_types=1);

namespace Moddix\SerpApi\Dto;

use Moddix\SerpApi\Exception\ValidationException;
use Moddix\SerpApi\Enum\Google\Safe;
use Moddix\SerpApi\Enum\Google\Tbm;
use Moddix\SerpApi\SearchEngineOptionsInterface;

final readonly class GoogleSearchOptions implements SearchEngineOptionsInterface
{
    // Advanced Google
    /**
     * Google CID (customer identifier) of a place.
     * Can be found as place_id in Google Search/Local APIs or data_cid in Google Maps API.
     * You can also acquire it using Google's CID converter.
     * @var string|null
     */
    public ?string $ludocid;

    /**
     * ID that can force Knowledge Graph map view to show up.
     * Obtainable via Local Pack API or Google Local API; also appears via GMB redirect.
     * @var string|null
     */
    public ?string $lsig;

    /**
     * Google Knowledge Graph ID (KGMID) of the listing to scrape.
     * For some searches, kgmid may override all other parameters except start.
     * @var string|null
     */
    public ?string $kgmid;

    /**
     * Cached search parameters of the Google Search to scrape.
     * For some searches, si may override all other parameters except start; can be used for KG tabs.
     * @var string|null
     */
    public ?string $si;

    /**
     * Controls rendering layouts/expansions for some elements (e.g., "gwp;0,7" for expanded knowledge graph).
     * @var string|null
     */
    public ?string $ibp;

    /**
     * Google-provided filter string. Values are provided under filters along with uds, q and serpapi_link.
     * @var string|null
     */
    public ?string $uds;

    // Localization
    /**
     * Google domain to use (defaults to google.com).
     * @var string|null
     */
    public ?string $google_domain;

    /**
     * Country to use for search. Two-letter country code (ISO 3166-1 alpha-2), e.g., "us", "fr".
     * @var string|null
     */
    public ?string $gl; // ISO 3166-1 alpha-2

    /**
     * Language to use for search. Two-letter language code (ISO 639-1), e.g., "en", "es".
     * @var string|null
     */
    public ?string $hl; // ISO 639-1

    /**
     * Countries to limit the search to. Format: country{CC}|country{CC}, e.g., "countryFR|countryDE".
     * @var string|null
     */
    public ?string $cr; // countryFR|countryDE

    /**
     * Languages to limit the search to. Format: lang_{lc}|lang_{lc}, e.g., "lang_fr|lang_de".
     * @var string|null
     */
    public ?string $lr; // lang_fr|lang_de

    /**
     * Defines where the search originates from (recommended city-level for realistic simulation).
     * Mutually exclusive with uule. If omitted, search may inherit proxy location; for consistent
     * country-specific filtering use gl alongside location.
     * @var string|null
     */
    public ?string $location;

    /**
     * Google-encoded location to use for the search. Mutually exclusive with location.
     * @var string|null
     */
    public ?string $uule;

    // Advanced Filters
    /**
     * Advanced search parameters not possible in the regular query (e.g., dates, news, videos, images, patents).
     * @var string|null
     */
    public ?string $tbs;

    /**
     * Level of filtering for adult content: active or off. By default, Google blurs explicit content.
     * @var Safe|null
     */
    public ?Safe $safe;

    /**
     * Exclude results from auto-corrected query when original query is misspelled. 1 to exclude, 0 to include (default).
     * May not prevent Google from returning auto-corrected results if no others are available.
     * @var int|null 0|1
     */
    public ?int $nfpr; // 0|1

    /**
     * Controls filters for 'Similar Results' and 'Omitted Results'. 1 (default) enables, 0 disables.
     * @var int|null 0|1
     */
    public ?int $filter; // 0|1

    // Search Type
    /**
     * Type of search to perform: none (regular search, no tbm param), isch (Images), lcl (Local), vid (Videos),
     * nws (News), shop (Shopping), pts (Patents), or other Google services.
     * @var Tbm|null
     */
    public ?Tbm $tbm;

    // Pagination
    /**
     * Result offset used for pagination (0 = first page, 10 = second, 20 = third, ...).
     * @var int|null
     */
    public ?int $start; // 0,10,20…

    public function __construct(
        ?string $ludocid = null,
        ?string $lsig = null,
        ?string $kgmid = null,
        ?string $si = null,
        ?string $ibp = null,
        ?string $uds = null,
        ?string $google_domain = null,
        ?string $gl = null,
        ?string $hl = null,
        ?string $cr = null,
        ?string $lr = null,
        ?string $location = null,
        ?string $uule = null,
        ?string $tbs = null,
        ?Safe $safe = null,
        ?int $nfpr = null,
        ?int $filter = null,
        ?Tbm $tbm = null,
        ?int $start = null
    ) {
        if ($location !== null && $uule !== null) {
            throw new ValidationException('Options location and uule are mutually exclusive');
        }
        if ($nfpr !== null && !in_array($nfpr, [0, 1], true)) {
            throw new ValidationException('nfpr must be 0 or 1');
        }
        if ($filter !== null && !in_array($filter, [0, 1], true)) {
            throw new ValidationException('filter must be 0 or 1');
        }
        if ($gl !== null && strlen($gl) !== 2) {
            throw new ValidationException('gl must be 2-letter ISO 3166-1 alpha-2');
        }
        if ($hl !== null && strlen($hl) !== 2) {
            throw new ValidationException('hl must be 2-letter ISO 639-1');
        }

        $this->ludocid = $ludocid;
        $this->lsig = $lsig;
        $this->kgmid = $kgmid;
        $this->si = $si;
        $this->ibp = $ibp;
        $this->uds = $uds;
        $this->google_domain = $google_domain;
        $this->gl = $gl;
        $this->hl = $hl;
        $this->cr = $cr;
        $this->lr = $lr;
        $this->location = $location;
        $this->uule = $uule;
        $this->tbs = $tbs;
        $this->safe = $safe;
        $this->nfpr = $nfpr;
        $this->filter = $filter;
        $this->tbm = $tbm;
        $this->start = $start;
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
            'ludocid' => $this->ludocid,
            'lsig' => $this->lsig,
            'kgmid' => $this->kgmid,
            'si' => $this->si,
            'ibp' => $this->ibp,
            'uds' => $this->uds,
            'google_domain' => $this->google_domain,
            'gl' => $this->gl,
            'hl' => $this->hl,
            'cr' => $this->cr,
            'lr' => $this->lr,
            'location' => $this->location,
            'uule' => $this->uule,
            'tbs' => $this->tbs,
        ];

        foreach ($map as $k => $v) {
            if ($v !== null) {
                $params[$k] = $v;
            }
        }

        if ($this->nfpr !== null) {
            $params['nfpr'] = (string)$this->nfpr;
        }
        if ($this->filter !== null) {
            $params['filter'] = (string)$this->filter;
        }
        if ($this->safe !== null) {
            $params['safe'] = $this->safe->value;
        }
        if ($this->tbm !== null) {
            $params['tbm'] = $this->tbm->value;
        }
        if ($this->start !== null) {
            $params['start'] = (string)$this->start;
        }

        return $params;
    }
}
