<?php

namespace App\Test;

use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;
use PHPUnit\TextUI\XmlConfiguration\CodeCoverage\Report\Php;

class CounterTest extends TestCase
{
    private Counter $counter;

    protected function setUp(): void
    {
        $this->counter = new Counter();
        echo "Membuat Counter" . PHP_EOL;
    }

    public function testCounter()
    {

        $this->counter->increment();
        Assert::assertEquals(1, $this->counter->getCounter());

        $this->counter->increment();
        self::assertEquals(2, $this->counter->getCounter());

        $this->counter->increment();
        $this->assertEquals(3, $this->counter->getCounter());
    }

    public function testIncomplete()
    {
        $this->assertEquals(0, $this->counter->getCounter());
        $this->markTestIncomplete("Test Incomplete");
    }

    /**
     * @test
     */
    public function increment()
    {

        $this->counter->increment();
        Assert::assertEquals(1, $this->counter->getCounter());
    }

    public function testFirst(): Counter
    {

        $this->counter->increment();
        $this->assertEquals(1, $this->counter->getCounter());

        return $this->counter;
    }
    /**
     * @depends testFirst
     */

    public function testSecond(Counter $counter): void
    {
        $this->markTestSkipped("Masih Ada error yang bingung");
        $counter->increment();
        $this->assertEquals(2, $counter->getCounter());
    }

    protected function tearDown(): void
    {
        echo "Tear Down" . PHP_EOL;
    }

    /**
     * @after
     */
    protected function after()
    {
        echo "After" . PHP_EOL;
    }
}
