<?php

namespace App\Services\User;

use App\Models\User\Permission;

final class PermissionService
{
    public function getAllPermissions()
    {
        return Permission::all();
    }

    public function searchInPermissions(string $query)
    {
        $result =Permission::query();

        $query && $result->where('name',"LIKE","%$query%")->orWhere('display_name',"LIKE","%$query%");

        return $result->paginate();
    }

    public function getPermission(string $id)
    {
        return Permission::findOrFail($id);
    }

    public function addPermission(array $data)
    {
        return Permission::create($data);
    }

    public function updatePermissionById(array $data, string $id)
    {
        return $this->getPermission($id)->update($data);
    }

    public function updatePermission(array $data, Permission $permission)
    {
        return $permission->update($data);
    }

    public function deletePermissionById(string $id)
    {
        return $this->getPermission($id)->delete();
    }

    public function deletePermission(Permission $permission)
    {
        return $permission->delete();
    }
}
