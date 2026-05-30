<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     * 
     * Validates that password:
     * - At least 8 characters long
     * - Contains at least one uppercase letter
     * - Contains at least one lowercase letter
     * - Contains at least one digit
     * - Contains at least one special character
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $isStrong = preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $value);

        if (!$isStrong) {
            $fail('The ' . $attribute . ' must be at least 8 characters and contain uppercase, lowercase, numbers, and special characters.');
        }
    }
}
