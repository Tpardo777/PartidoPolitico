<?php
namespace App\Domain\PartidoPolitico\Entity;

use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoNombre;
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoPais;
use App\Domain\PartidoPolitico\ValueObject\PartidoPoliticoEslogan;

class PartidoPolitico
{
    private ?int $id;
    private PartidoPoliticoNombre $nombre;
    private PartidoPoliticoEslogan $eslogan;
    private string $presidente;
    private string $secretario;
    private string $tesorero;
    private PartidoPoliticoPais $pais;
    private int $num_presidentes;
    private int $num_gobernadores;
    private int $num_alcaldes;
    private int $num_concejales;
    private int $num_congresistas;

    public function __construct(
        PartidoPoliticoNombre $nombre,
        PartidoPoliticoEslogan $eslogan,
        string $presidente,
        string $secretario,
        string $tesorero,
        PartidoPoliticoPais $pais,
        int $num_presidentes = 0,
        int $num_gobernadores = 0,
        int $num_alcaldes = 0,
        int $num_concejales = 0,
        int $num_congresistas = 0,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->eslogan = $eslogan;
        $this->presidente = $presidente;
        $this->secretario = $secretario;
        $this->tesorero = $tesorero;
        $this->pais = $pais;
        $this->num_presidentes = $num_presidentes;
        $this->num_gobernadores = $num_gobernadores;
        $this->num_alcaldes = $num_alcaldes;
        $this->num_concejales = $num_concejales;
        $this->num_congresistas = $num_congresistas;
    }

    public function getId(): ?int { return $this->id; }
    public function getNombre(): PartidoPoliticoNombre { return $this->nombre; }
    public function getEslogan(): PartidoPoliticoEslogan { return $this->eslogan; }
    public function getPresidente(): string { return $this->presidente; }
    public function getSecretario(): string { return $this->secretario; }
    public function getTesorero(): string { return $this->tesorero; }
    public function getPais(): PartidoPoliticoPais { return $this->pais; }
    public function getNumPresidentes(): int { return $this->num_presidentes; }
    public function getNumGobernadores(): int { return $this->num_gobernadores; }
    public function getNumAlcaldes(): int { return $this->num_alcaldes; }
    public function getNumConcejales(): int { return $this->num_concejales; }
    public function getNumCongresistas(): int { return $this->num_congresistas; }
}
