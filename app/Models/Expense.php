<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_group_id',
        'title',
        'amount',
        'paid_by',
        'expense_date',
        'description',
        'share_amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'share_amount' => 'decimal:2',
            'expense_date' => 'date',
        ];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(ExpenseGroup::class, 'expense_group_id');
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'expense_user')
            ->withPivot('share_amount')
            ->withTimestamps();
    }
}
