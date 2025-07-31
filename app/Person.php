<?php

namespace App\Test;

use Exception;

class Person
{
    public function __construct(private string $name) {}


    public function  sayHello(?string $name): string
    {
        if ($name ===  null) throw new Exception();

        return "Hallo $name My Name is $this->name";
    }

    public function sayGoodBye(?string $name)
    {
        echo "Good Bye $name" . PHP_EOL;
    }
}
