<?php

declare(strict_types=1);

namespace Moddix\SerpApi\Enum\Bing;

enum SafeSearch: string
{
    case Off = 'Off';
    case Moderate = 'Moderate';
    case Strict = 'Strict';
}

