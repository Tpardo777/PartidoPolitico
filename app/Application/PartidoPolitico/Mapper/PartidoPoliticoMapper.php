<?php
namespace Application\PartidoPolitico\Mapper;

use App\Domain\PartidoPolitico\Entity\PartidoPolitico;
use Application\PartidoPolitico\Dto\Response\PartidoPoliticoResponse;

class PartidoPoliticoMapper
{
    public static function toResponse(PartidoPolitico $partido, int $id = 0): PartidoPoliticoResponse
    {
        return new PartidoPoliticoResponse(
            $id,
            $partido->getNombre(),
            $partido->getEslogan(),
            $partido->getPresidente(),
            $partido->getSecretario(),
            $partido->getTesorero(),
            $partido->getPais(),
            $partido->getNumPresidentes(),
            $partido->getNumGobernadores(),
            $partido->getNumAlcaldes(),
            $partido->getNumConcejales(),
            $partido->getNumCongresistas()
        );
    }
}
