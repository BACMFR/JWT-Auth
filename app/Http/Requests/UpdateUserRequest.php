<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $userId = $this->route('id');
        return [
            'name'=>'sometimes|string|max:255',
            'email'=>"sometimes|email|unique:users,email,$userId",
            'password'=>'sometimes|string|confirmed|min:8',
            'role'=>'sometimes|in:user,admin'
        ];
    }
}