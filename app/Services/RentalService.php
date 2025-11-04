<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Rental;
use Carbon\Carbon;

class RentalService
{
    public function rentBook($userId, $bookId, $days)
    {
        $book = Book::find($bookId);
        if (!$book) return null;

        $startDate = Carbon::now();
        $endDate = Carbon::now()->addDays((int)$days);

        $rental = Rental::create([
            'user_id' => $userId,
            'book_id' => $bookId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'returned' => false,
            'late' => false,
        ]);

        $book->decrement('stock');
        $rental->load('book');
        return $rental;
    }

    public function returnBook($userId, $rentalId)
    {
        $rental = Rental::where('id', $rentalId)
            ->where('user_id', $userId)
            ->where('returned', false)
            ->first();
        if (!$rental) return null;

        $now = Carbon::now();
        $isLate = $rental->end_date && $now->gt($rental->end_date);

        $rental->update([
            'returned' => true,
            'returned_at' => $now,
            'late' => $isLate,
        ]);

        $rental->book->increment('stock');
        $rental->load('book');
        return $rental;
    }

    public function myRentalsWithRemainingDays($userId, $pageNumber)
    {
        $rentals = Rental::where('user_id', $userId)
            ->with('book')
            ->paginate($pageNumber);

        $rentals->each(function ($rental) {
            $now = \Carbon\Carbon::now();
            $late = false;
            $remainingDays = null;

            if ($rental->end_date) {
                $endDate = \Carbon\Carbon::parse($rental->end_date);

                if ($now->lt($endDate)) {
                    $diff = $endDate->diff($now);
                    $remainingDays = sprintf('%d days %d hours', $diff->d, $diff->h);
                } else {
                    $late = true;
                    $remainingDays = 'overdue';
                }
            }

            $rental->late = $late;
            $rental->remaining_days = $remainingDays;
        });

        return $rentals;
    }


}
