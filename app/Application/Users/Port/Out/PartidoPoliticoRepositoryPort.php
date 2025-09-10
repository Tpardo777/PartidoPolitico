<?php
namespace Application\PartidoPolitico\Port\Out;

use App\Domain\PartidoPolitico\Entity\PartidoPolitico;

interface PartidoPoliticoRepositoryPort
{
    public function save(PartidoPolitico $partido): void;
    public function update(int $id, PartidoPolitico $partido): void;
    public function delete(int $id): void;
    public function findById(int $id): ?PartidoPolitico;
    public function findAll(): array;
}
