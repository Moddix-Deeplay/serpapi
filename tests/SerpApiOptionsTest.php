<?php


use Moddix\SerpApi\Dto\SerpApiOptions;
use Moddix\SerpApi\Enum\SerpApi\Device;
use Moddix\SerpApi\Enum\SerpApi\Output;
use PHPUnit\Framework\TestCase;

class SerpApiOptionsTest extends TestCase
{
    public function testIsArray()
    {
        $options = new SerpApiOptions();
        $array = $options->toArray();

        $this->assertIsArray($array);
    }

    public function testToArray()
    {
        $options = new SerpApiOptions(
            output: Output::json,
            device: Device::desktop,
            no_cache: true,
            async: false,
            zero_trace: false
        );
        $array = $options->toArray();

        $this->assertEquals([
            'output' => 'json',
            'device' => 'desktop',
            'no_cache' => 'true',
            'async' => 'false',
            'zero_trace' => 'false'
        ], $array);
    }

    public function testAsyncWithNocache()
    {
        $this->expectException(\Moddix\SerpApi\Exception\ValidationException::class);
        new SerpApiOptions(no_cache: true, async: true);
    }

    public function testJsonRestrictor()
    {
        $this->expectException(\Moddix\SerpApi\Exception\ValidationException::class);
        new SerpApiOptions(output: Output::html, json_restrictor: 'fields');
    }

    public function testJsonRestrictorValue()
    {
        $options = new SerpApiOptions(
            output: Output::json,
            device: Device::desktop,
            no_cache: false,
            async: false,
            json_restrictor: 'fields'
        );
        $array = $options->toArray();

        $this->assertEquals([
            'output' => 'json',
            'device' => 'desktop',
            'no_cache' => 'false',
            'async' => 'false',
            'zero_trace' => 'false',
            'json_restrictor' => 'fields'
        ], $array);
    }
}
