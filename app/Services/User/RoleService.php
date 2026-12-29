<?php

namespace App\Services\User;

use App\Models\User\Role;

final class RoleService
{
    public function getAllRoles()
    {
        return Role::all();
    }

    public function searchInRoles(string $query)
    {
        $result = Role::query()->with('permissions:id,name,display_name');

        $query && $result->where('name',"LIKE","%$query%")->orWhere('display_name',"LIKE","%$query%");

        return $result->paginate();
    }

    public function getRole(string $id)
    {
        return Role::findOrFail($id);
    }

    public function getRoleWithPermissions(string $id)
    {
        $role = $this->getRole($id);
        $role->load('permissions');
        return $role;
    }

    public function addRole(array $data)
    {
        return Role::create($data);
    }

    public function updateRoleById(array $data, string $id)
    {
        return $this->getRole($id)->update($data);
    }

    public function updateRole(array $data, Role $role)
    {
        return $role->update($data);
    }
    
    public function updateRolePermissionsById(array $permissions, string $id)
    {
        return $this->getRole($id)->permissions()->sync($permissions);
    }

    public function deleteRoleById(string $id)
    {
        return $this->getRole($id)->delete();
    }

    public function deleteRole(Role $role)
    {
        return $role->delete();
    }
}
