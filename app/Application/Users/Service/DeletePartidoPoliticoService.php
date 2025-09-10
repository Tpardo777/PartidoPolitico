<?php
namespace Application\PartidoPolitico\Service;

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;

class DeletePartidoPoliticoService
{
    private PartidoPoliticoRepositoryPort $repository;

    public function __construct(PartidoPoliticoRepositoryPort $repository)
    {
        $this->repository = $repository;
    }

    public function execute(int $id): void
    {
        $this->repository->delete($id);
    }
}
