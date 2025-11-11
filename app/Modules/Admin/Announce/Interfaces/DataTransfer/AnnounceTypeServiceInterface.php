<?php

namespace App\Modules\Admin\Announce\Interfaces\DataTransfer;

use App\Models\AnnounceType;

interface AnnounceTypeServiceInterface
{
    public function getAllAnnounceTypes();
    public function findAnnounceTypeById(int $id): AnnounceType|null;
}
