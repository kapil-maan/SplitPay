<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\User;

class UniqueEmail implements ValidationRule
{
    protected $userId;

    /**
     * Create a new rule instance.
     * 
     * @param int|null $userId - If provided, ignores this user's email (for updates)
     */
    public function __construct($userId = null)
    {
        $this->userId = $userId;
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = User::where('email', $value);

        // If userId is provided, exclude it from the check (useful for updates)
        if ($this->userId) {
            $query->where('id', '!=', $this->userId);
        }

        if ($query->exists()) {
            $fail('The ' . $attribute . ' has already been taken.');
        }
    }
}
