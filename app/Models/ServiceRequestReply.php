<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['message', 'from_staff', 'admin_id'])]
class ServiceRequestReply extends Model
{
    protected function casts(): array
    {
        return ['from_staff' => 'boolean'];
    }
}
