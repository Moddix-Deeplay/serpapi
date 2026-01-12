<?php

declare(strict_types=1);

namespace Moddix\SerpApi\Enum\SerpApi;

enum Output: string
{
    case json = 'json';
    case html = 'html';
}

