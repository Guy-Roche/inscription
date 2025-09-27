<?php

namespace App\Http\Requests;

use App\Rules\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'name' => ['required', 'string', 'max:255'], // Nom complet
        'username' => ['required', 'string', 'max:255', 'unique:users,username'], // Identifiant unique
        'email' => ['required', 'email', 'unique:users,email'], // Email valide et unique
        'password' => ['required', 'string', 'confirmed', new StrongPassword()],
        'role' => ['required', 'in:admin,user'], // Rôle limité à admin ou user

        ];
    }

    public function messages(): array
{
    return [
        'username.unique' => 'Ce nom d’utilisateur est déjà pris.',
        'email.unique' => 'Cet email est déjà enregistré.',
        'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        'role.in' => 'Le rôle doit être soit admin, soit user.',0
    ];
}

}
