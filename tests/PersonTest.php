<?php

namespace App\Test;

use Exception;
use PHPUnit\Framework\TestCase;

class PersonTest extends TestCase
{
    public function testSuccess()
    {
        $person = new Person("Eko");
        $this->assertEquals("Hallo Budi My Name is Eko", $person->sayHello("Budi"));
    }

    public function testException()
    {
        $person = new Person("Eko");
        $this->expectException(Exception::class);
        $person->sayHello(null);
    }
}
