<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class DecryptExists implements ValidationRule
{
    protected $table, $column;

    public function __construct(string $table, string $column = 'id')
    {
        $this->table = $table;
        $this->column = $column;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $decrypted = decrypt($value);
            request()->merge([$attribute => $decrypted]);

            if (!DB::table($this->table)->where($this->column, $decrypted)->exists()) {
                $fail("The selected $attribute is invalid.");
            }
        } catch (\Exception $e) {
            $fail("The $attribute is invalid or could not be decrypted.");
        }
    }
}
