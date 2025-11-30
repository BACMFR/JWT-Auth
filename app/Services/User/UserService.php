<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function all()
    {
        return Cache::remember('users_list', 60, function () {
            return User::latest()->get();
        });
    }

    public function find($id)
    {
        return Cache::remember("user_{$id}", 60, function () use ($id) {
            return User::findOrFail($id);
        });
    }

    public function update($id, array $data)
    {
        $user = User::findOrFail($id);

        if(isset($data['password'])){
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        Cache::forget("user_{$id}");
        Cache::forget('users_list');

        return $user;
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        Cache::forget("user_{$id}");
        Cache::forget('users_list');

        return true;
    }
}