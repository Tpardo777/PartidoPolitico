<?php
namespace Application\PartidoPolitico\Port\In;

use Application\PartidoPolitico\Dto\Query\ListPartidoPoliticoQuery;
use Application\PartidoPolitico\Dto\Response\PartidoPoliticoListResponse;
use Application\PartidoPolitico\Dto\Response\PartidoPoliticoResponse;

class ListPartidoPoliticoUseCase
{
    public function execute(ListPartidoPoliticoQuery $query): PartidoPoliticoListResponse
    {
        // Simulación: 2 partidos
        $partidos = [
            new PartidoPoliticoResponse(1, "Partido A", "Eslogan A", "Ana", "Luis", "Pedro", "CO", 1, 2, 3, 4, 5),
            new PartidoPoliticoResponse(2, "Partido B", "Eslogan B", "Juan", "Marta", "Laura", "MX", 0, 1, 2, 3, 4),
        ];

        return new PartidoPoliticoListResponse($partidos);
    }
}
