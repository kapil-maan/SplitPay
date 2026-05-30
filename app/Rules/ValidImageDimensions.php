<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Intervention\Image\ImageManagerStatic as Image;

class ValidImageDimensions implements ValidationRule
{
    protected $minWidth;
    protected $minHeight;
    protected $maxWidth;
    protected $maxHeight;

    /**
     * Create a new rule instance.
     * 
     * @param int $minWidth
     * @param int $minHeight
     * @param int $maxWidth
     * @param int $maxHeight
     */
    public function __construct($minWidth = 100, $minHeight = 100, $maxWidth = 2000, $maxHeight = 2000)
    {
        $this->minWidth = $minWidth;
        $this->minHeight = $minHeight;
        $this->maxWidth = $maxWidth;
        $this->maxHeight = $maxHeight;
    }

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Check if file is uploaded
        if (!$value || !$value->isValid()) {
            $fail('The ' . $attribute . ' file is not valid.');
            return;
        }

        // Get image dimensions
        $image = Image::make($value->path());
        $width = $image->width();
        $height = $image->height();

        // Validate dimensions
        if ($width < $this->minWidth || $height < $this->minHeight) {
            $fail("The $attribute must be at least {$this->minWidth}x{$this->minHeight} pixels.");
        }

        if ($width > $this->maxWidth || $height > $this->maxHeight) {
            $fail("The $attribute must not exceed {$this->maxWidth}x{$this->maxHeight} pixels.");
        }
    }
}
