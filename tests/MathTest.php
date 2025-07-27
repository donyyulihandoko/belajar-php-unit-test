<?php

namespace App\Test;

use phpDocumentor\Reflection\Types\This;
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertEquals;

class MathTest extends TestCase
{
    public function testManual()
    {
        $this->assertEquals(10, Math::sum([5, 5]));
        $this->assertEquals(20, Math::sum([5, 5, 5, 5]));
        $this->assertEquals(2, Math::sum([1, 1]));
        $this->assertEquals(15, Math::sum([10, 5]));
        $this->assertEquals(0, Math::sum([]));
    }

    /**
     * @dataProvider mathSumData
     */
    public function testDataProvider(array $values, int $expected)
    {
        $this->assertEquals($expected, Math::sum($values));
    }

    public function mathSumData(): array
    {
        return [
            [[10, 10], 20],
            [[2, 10], 12],
            [[5, 15, 5], 25],
            [[], 0],
        ];
    }

    /**
     * @testWith  [[10, 10], 20]
     *           [[2, 10], 12]
     *          [[5, 15, 5], 25]
     *           [[], 0]
     */
    public function testWith(array $values, int $expected)
    {
        $this->assertEquals($expected, Math::sum($values));
    }
}
