<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrow_number',
        'return_number',
        'member_id',
        'book_id',
        'borrow_date',
        'return_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'borrow_date' => 'date',
            'return_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (self $borrowing) {
            if (empty($borrowing->borrow_number)) {
                $borrowing->updateQuietly([
                    'borrow_number' => 'BRW-' . str_pad((string) $borrowing->id, 6, '0', STR_PAD_LEFT),
                ]);
            }
        });
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function isReturned()
    {
        return $this->status === 'returned';
    }

    public function isOverdue()
    {
        return $this->status === 'overdue' || ($this->status === 'borrowed' && $this->borrow_date->addDays(14)->isPast());
    }
}
