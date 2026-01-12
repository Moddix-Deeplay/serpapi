<?php

use Moddix\SerpApi\Dto\GoogleSearchOptions;
use Moddix\SerpApi\Enum\Google\Safe;
use Moddix\SerpApi\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class GoogleSearchOptionsTest extends TestCase
{
    public function testIsArray()
    {
        $options = new GoogleSearchOptions();
        $array = $options->toArray();

        $this->assertIsArray($array);
    }

    public function testToArrayWithDefault()
    {
        $options = new GoogleSearchOptions();
        $array = $options->toArray();

        $this->assertEmpty($array);
    }

    public function testToArray()
    {
        $options = new GoogleSearchOptions(
            gl: 'US',
            hl: 'en',
            safe: Safe::off,
            start: 10

        );
        $array = $options->toArray();

        $this->assertEquals([
            'gl' => 'US',
            'hl' => 'en',
            'safe' => 'off',
            'start' => '10'
        ], $array);
    }

    public function testLocationAndUule()
    {
        $this->expectException(ValidationException::class);
        new GoogleSearchOptions(
            location: 'New York, NY',
            uule: 'w+CAIQICI'
        );
    }

    public function testNfpr()
    {
        $this->expectException(ValidationException::class);
        new GoogleSearchOptions(
            nfpr: 2
        );
    }

    public function testFilter()
    {
        $this->expectException(ValidationException::class);
        new GoogleSearchOptions(
            filter: 2
        );
    }

    public function testGl()
    {
        $this->expectException(ValidationException::class);
        new GoogleSearchOptions(
            gl: 'USA'
        );
    }

    public function testHl()
    {
        $this->expectException(ValidationException::class);
        new GoogleSearchOptions(
            hl: 'english'
        );
    }
}