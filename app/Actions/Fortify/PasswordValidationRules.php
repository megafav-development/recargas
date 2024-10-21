<?php

namespace App\Actions\Fortify;

use Illuminate\Validation\Rules\Password;

trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array
     */
    protected function passwordRules()
    {
        $passwordRules = (new Password(10))
            ->numbers()
            ->symbols()
            ->mixedCase();

        return ['required', 'string', $passwordRules, 'confirmed'];
    }
}
