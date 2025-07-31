<?php

namespace App\Test;

use phpDocumentor\Reflection\Types\Void_;
use PHPUnit\Framework\TestCase;

class CounterStaticTest extends TestCase
{
    private static Counter $counter;

    /**
     * beforeClass
     */
    public static function setUpBeforeClass(): void
    {
        self::$counter = new Counter();
    }

    public function testCounterFirst(): void
    {
        self::$counter->increment();
        $this->assertEquals(1, self::$counter->getCounter());
    }

    public function testCounterSecond(): void
    {
        self::$counter->increment();
        $this->assertEquals(2, self::$counter->getCounter());
    }

    /**
     * @afterClass
     */
    public static function tearDownAfterClass(): void
    {
        echo "Unit Test Selesai" . PHP_EOL;
    }
}
