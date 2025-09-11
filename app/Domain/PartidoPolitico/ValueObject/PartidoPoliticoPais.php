<?php
namespace App\Domain\PartidoPolitico\ValueObject;

class PartidoPoliticoPais
{
    private string $pais;

    public function __construct(string $pais)
    {
        $this->pais = $pais;
    }

    public function getValue(): string
    {
        return $this->pais;
    }

    public function __toString(): string
    {
        return $this->pais;
    }
}
