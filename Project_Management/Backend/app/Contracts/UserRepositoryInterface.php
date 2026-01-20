<?php

namespace App\Contracts;

interface UserRepositoryInterface
{
    public function findByUsername(string $username);
    public function create(array $data);
    public function findById(int $id);
}