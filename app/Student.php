<?php

namespace App\Test;

class Student
{
    private string $nim, $name, $email;
    private int $graduate;


    public function getNim(): string
    {
        return $this->nim;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getGraduate(): int
    {
        return $this->graduate;
    }

    public function setNim(string $nim): self
    {
        $this->nim = $nim;
        return $this;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function setGraduate(int $graduate): self
    {
        $this->graduate = $graduate;
        return $this;
    }
}
