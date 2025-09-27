<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    /**
     * Vérifie que le mot de passe est fort :
     * - min 8 caractères
     * - au moins une majuscule
     * - au moins une minuscule
     * - au moins un chiffre
     * - au moins un caractère spécial
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $hasUppercase = preg_match('/[A-Z]/', $value);
        $hasLowercase = preg_match('/[a-z]/', $value);
        $hasDigit     = preg_match('/[0-9]/', $value);
        $hasSpecial   = preg_match('/[\W]/', $value); // \W = non alphanumérique
        $hasLength    = strlen($value) >= 5;

        if (!($hasUppercase && $hasLowercase && $hasDigit && $hasSpecial && $hasLength)) {
            $fail("Le mot de passe doit contenir au moins 5 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.");
        }
    }
}
