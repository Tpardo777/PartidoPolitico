<?php
namespace App\Infrastructure\Entrypoint\Rest\PartidoPolitico\Response;

use App\Domain\PartidoPolitico\Entity\PartidoPolitico;

class PartidoPoliticoListHttpResponse
{
    public static function fromEntities(array $partidos): array
    {
        return array_map(fn(PartidoPolitico $p) => PartidoPoliticoHttpResponse::fromEntity($p), $partidos);
    }
}
