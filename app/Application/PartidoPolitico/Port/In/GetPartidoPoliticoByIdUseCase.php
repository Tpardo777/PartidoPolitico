<?php
namespace Application\PartidoPolitico\Port\In;

use Application\PartidoPolitico\Dto\Query\GetPartidoPoliticoByIdQuery;
use Application\PartidoPolitico\Dto\Response\PartidoPoliticoResponse;

class GetPartidoPoliticoByIdUseCase
{
    public function execute(GetPartidoPoliticoByIdQuery $query): PartidoPoliticoResponse
    {
        // Aquí deberías buscar en la BD. Por ahora simulemos un partido.
        return new PartidoPoliticoResponse(
            $query->id,
            "Partido Ejemplo",
            "Eslogan ejemplo",
            "Presidente ejemplo",
            "Secretario ejemplo",
            "Tesorero ejemplo",
            "CO",
            1,
            2,
            3,
            10,
            5
        );
    }
}
