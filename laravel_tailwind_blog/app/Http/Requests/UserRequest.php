<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            //
            'name'=>'required|string',
            'email'=>'required|email|unique:users',
            'roles'=>'required',
            'is_active'=>'required',
            'password'=> 'required'
        ];
    }
    public function messages()
    {
        return [
            //
            "name.required" => "This name is required",
            "email.required" => "This email is required",
            "role_id.required" => "This role is required",
            "is_active.required" => "This is_active is required",
            "password.required" => "This password is required",
        ];
    }
}
