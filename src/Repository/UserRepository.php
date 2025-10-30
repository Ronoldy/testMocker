<?php

namespace App\Repository;

interface UserRepository
{
    public function findById(int $id): ?array;
    public function save(array $user): bool;
}