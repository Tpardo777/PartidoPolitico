<?php
namespace App\Domain\PartidoPolitico\ValueObject;

class PartidoPoliticoNombre
{
    private string $nombre;

    public function __construct(string $nombre)
    {
        if (empty($nombre)) {
            throw new \InvalidArgumentException("El nombre no puede estar vacío");
        }
        $this->nombre = $nombre;
    }

    public function value(): string
    {
        return $this->nombre;
    }

    public function __toString(): string
    {
        return $this->nombre;
    }
}

