<?php
namespace Application\PartidoPolitico\Dto\Response;

class PartidoPoliticoListResponse
{
    /** @var PartidoPoliticoResponse[] */
    public array $partidos;

    public function __construct(array $partidos)
    {
        $this->partidos = $partidos;
    }
}
