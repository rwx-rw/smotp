<?php

namespace App\Services\User;

use App\Models\User\User;

final class UserService
{

    public function searchInUsers(string $query)
    {
        $result = User::query()->with('roles:id,name,display_name');

        $query && $result->where('phone',"LIKE","%$query%");

        return $result->paginate();
    }

    public function getUser(string $id)
    {
        return User::findOrFail($id);
    }

    public function getUserWithRoles(string $id)
    {
        $role = $this->getUser($id);
        $role->load('roles');
        return $role;
    }

    public function addUser(array $data)
    {
        return User::create($data);
    }
    
    public function updateUserRolesById(array $roles, string $id)
    {
        return $this->getUser($id)->roles()->sync($roles);
    }
}
