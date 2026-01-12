<?php


use Moddix\SerpApi\Dto\BingSearchOptions;
use Moddix\SerpApi\Enum\Bing\SafeSearch;
use Moddix\SerpApi\Exception\ValidationException;
use PHPUnit\Framework\TestCase;

class BingSearchOptionsTest extends TestCase
{
    public function testIsArray()
    {
        $options = new BingSearchOptions();
        $array = $options->toArray();

        $this->assertIsArray($array);
    }

    public function testToArrayWithDefault()
    {
        $options = new BingSearchOptions();
        $array = $options->toArray();

        $this->assertEmpty($array);
    }

    public function testToArray()
    {
        $options = new BingSearchOptions(
            cc: 'us',
            safeSearch: SafeSearch::Moderate,

        );
        $array = $options->toArray();

        $this->assertEquals([
            'cc' => 'us',
            'safeSearch' => 'Moderate'
        ], $array);
    }

    public function testMktAndCc()
    {
        $this->expectException(ValidationException::class);
        new BingSearchOptions(
            mkt: 'en-US',
            cc: 'us'
        );
    }

    public function testCc()
    {
        $this->expectException(ValidationException::class);
        new BingSearchOptions(
            cc: 'usa'
        );
    }
}
