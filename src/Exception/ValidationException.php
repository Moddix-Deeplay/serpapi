<?php

declare(strict_types=1);

namespace Moddix\SerpApi\Exception;

use RuntimeException;

final class ValidationException extends RuntimeException implements SerpApiException {}
