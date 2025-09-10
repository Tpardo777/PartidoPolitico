<?php
namespace Application\PartidoPolitico\Service;

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
use App\Domain\PartidoPolitico\Entity\PartidoPolitico;

class UpdatePartidoPoliticoService
{
    private PartidoPoliticoRepositoryPort $repository;

    public function __construct(PartidoPoliticoRepositoryPort $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id, PartidoPolitico $partido): void
    {
        $this->repository->update($id, $partido);
    }
}
