<?php
namespace App\Domain\PartidoPolitico\ValueObject;

class PartidoPoliticoEslogan
{
    private string $eslogan;

    public function __construct(string $eslogan)
    {
       
        if (empty(trim($eslogan))) {
            throw new \InvalidArgumentException("El eslogan no puede estar vacío.");
        }

        if (strlen($eslogan) < 3) {
            throw new \InvalidArgumentException("El eslogan debe tener al menos 3 caracteres.");
        }

        $this->eslogan = $eslogan;
    }

    public function value(): string
    {
        return $this->eslogan;
    }

    public function __toString(): string
    {
        return $this->eslogan;
    }
}
