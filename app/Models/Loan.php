<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    const FINE_PER_DAY = 5; // piso bawat araw na late

    protected $fillable = ['book_id', 'borrower_name', 'borrowed_at', 'due_at', 'returned_at'];
    protected $casts = ['borrowed_at' => 'date', 'due_at' => 'date', 'returned_at' => 'date'];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function daysLate(): int
    {
        $end = $this->returned_at ?? today();
        return $end->gt($this->due_at) ? (int) $this->due_at->diffInDays($end) : 0;
    }

    public function fine(): int
    {
        return $this->daysLate() * self::FINE_PER_DAY;
    }
}
