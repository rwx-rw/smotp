<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'display_name','description'])]
class Permission extends Model
{
    /** @use HasFactory<\Database\Factories\User\PermissionFactory> */
    use HasFactory,HasUuids;
}
