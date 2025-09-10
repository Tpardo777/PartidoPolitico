<?php
namespace Application\PartidoPolitico\Service;

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;
use App\Domain\PartidoPolitico\Entity\PartidoPolitico;

class GetPartidoPoliticoByIdService
{
    private PartidoPoliticoRepositoryPort $repository;

    public function __construct(PartidoPoliticoRepositoryPort $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id): ?PartidoPolitico
    {
        return $this->repository->findById($id);
    }
}
