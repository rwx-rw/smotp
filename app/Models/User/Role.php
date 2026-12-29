<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'display_name','description'])]
class Role extends Model
{
    /** @use HasFactory<\Database\Factories\User\RoleFactory> */
    use HasFactory,HasUuids;

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }
}
