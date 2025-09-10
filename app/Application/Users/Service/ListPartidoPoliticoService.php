<?php
namespace Application\PartidoPolitico\Service;

use Application\PartidoPolitico\Port\Out\PartidoPoliticoRepositoryPort;

class ListPartidoPoliticoService
{
    private PartidoPoliticoRepositoryPort $repository;

    public function __construct(PartidoPoliticoRepositoryPort $repository)
    {
        $this->repository = $repository;
    }

    public function execute(): array
    {
        return $this->repository->findAll();
    }
}
