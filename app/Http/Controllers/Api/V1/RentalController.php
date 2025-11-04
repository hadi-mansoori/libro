<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Book\RentBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Rental;
use App\Services\RentalService;
use App\Http\Resources\Api\v1\Book\BookResource;
use App\Http\Resources\Api\v1\Book\RentalResource;
use Illuminate\Http\Response;

class RentalController extends Controller
{
    protected RentalService $rentalService;

    public function __construct(RentalService $rentalService)
    {
        $this->rentalService = $rentalService;
    }

    public function books(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 20);
        $books = Book::where('is_visible', true)->paginate($perPage);
        return Response::paginate($books, __('rent.books_retrieved'), null, BookResource::class);
    }

    public function rentBook(RentBookRequest $request): JsonResponse
    {
        $userId = $request->user()->id;
        $bookId = (int) $request->book_id;

        $existingRental = Rental::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->where('returned', false)
            ->first();

        if ($existingRental) {
            return Response::badRequest(['book' => [__('rent.already_rented')]]);
        }

        $rental = $this->rentalService->rentBook($userId, $bookId, (int) $request->days);

        if (!$rental) {
            return Response::badRequest(['book' => [__('rent.book_not_found_or_out_of_stock')]]);
        }

        return Response::created(new RentalResource($rental), __('rent.book_rented'));
    }

    public function returnBook(Request $request, int $id): JsonResponse
    {
        $rental = $this->rentalService->returnBook($request->user()->id, $id);

        if (!$rental) {
            return Response::notFound(__('rent.rental_not_found_or_returned'));
        }

        return Response::success(new RentalResource($rental), __('rent.book_returned'));
    }

    public function myRentals(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 20);
        $rentals = $this->rentalService->myRentalsWithRemainingDays($request->user()->id, $perPage);
        return Response::paginate($rentals, __('rent.your_rentals'), null, RentalResource::class);
    }
}
