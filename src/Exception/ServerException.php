<?php

declare(strict_types=1);

namespace Moddix\SerpApi\Exception;

use RuntimeException;

final class ServerException extends RuntimeException implements SerpApiException {}
