<?php

namespace App\Repositories\Eloquent;

use App\Models\ContactChannel;
use App\Repositories\Interfaces\ContactChannelRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ContactChannelRepository extends BaseRepository implements ContactChannelRepositoryInterface
{
    public function __construct(ContactChannel $model)
    {
        parent::__construct($model);
    }

    public function getAllOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->orderBy('stt', 'asc')
            ->orderBy('id', 'asc')
            ->get();
    }

    public function getActiveOrdered(): Collection
    {
        return $this->model
            ->newQuery()
            ->select(['id', 'uuid', 'name', 'type', 'value', 'avatar', 'icon_class', 'bg_color', 'pulse', 'open_new_tab', 'stt', 'status'])
            ->where('status', 1)
            ->orderBy('stt', 'asc')
            ->orderBy('id', 'asc')
            ->get();
    }

    public function getMaxOrder(): int
    {
        return (int) $this->model->newQuery()->max('stt');
    }

    public function updateOrderByUuids(array $uuids): void
    {
        foreach (array_values($uuids) as $index => $uuid) {
            $this->model
                ->newQuery()
                ->where('uuid', $uuid)
                ->update(['stt' => $index + 1]);
        }
    }
}
