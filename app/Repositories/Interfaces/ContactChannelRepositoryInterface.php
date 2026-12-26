<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface ContactChannelRepositoryInterface extends RepositoryInterface
{
    public function getAllOrdered(): Collection;

    public function getActiveOrdered(): Collection;

    public function getMaxOrder(): int;

    public function updateOrderByUuids(array $uuids): void;
}
