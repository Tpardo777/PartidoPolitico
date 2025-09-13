<?php
namespace App\Domain\PartidoPolitico\ValueObject;

class PartidoPoliticoPais
{
    private string $pais;

    public function __construct(string $pais)
    {
        $pais = trim($pais);

        if (empty($pais)) {
            throw new \InvalidArgumentException("El país no puede estar vacío.");
        }

        if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $pais)) {
            throw new \InvalidArgumentException("El país solo puede contener letras y espacios.");
        }

        if (strlen($pais) < 5 || strlen($pais) > 50) {
            throw new \InvalidArgumentException("El país debe tener entre 2 y 50 caracteres.");
        }

        $this->pais = $pais;
    }

    public function value(): string
    {
        return $this->pais;
    }

    public function __toString(): string
    {
        return $this->pais;
    }
}
