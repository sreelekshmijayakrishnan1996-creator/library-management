<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Notifications\BookBorrowedNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookBorrowedMail;

class BorrowController extends Controller
{
    public function index()
    {
        $borrows = Borrow::with('book', 'member.user')
            ->latest()
            ->paginate(10);

        return view('borrows.index', compact('borrows'));
    }

    public function create()
    {
        $books = Book::where('available_quantity', '>', 0)->get();
        $members = Member::with('user')->get();

        return view('borrows.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->available_quantity <= 0) {
            return back()->with('error', 'Book is not available.');
        }

        // Create borrow record
        $borrow = Borrow::create([
            'book_id' => $request->book_id,
            'member_id' => $request->member_id,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
            'status' => 'Borrowed',
            'fine' => 0,
        ]);

        // Reduce available quantity
        $book->decrement('available_quantity');

        // Load relationships
        $borrow->load('book', 'member.user');

        // Get member
        $member = $borrow->member;

        // Send Email
        if ($member && $member->user && $member->user->email) {
            Mail::to($member->user->email)
                ->queue(new BookBorrowedMail($borrow, $book, $member));
        }

        // Send Database Notification
        if ($member && $member->user) {
            $member->user->notify(
                new BookBorrowedNotification($borrow->book->title)
            );
        }

        return redirect()
            ->route('borrows.index')
            ->with('success', 'Book Borrowed Successfully.');
    }

    public function returnBook(Borrow $borrow)
    {
        if ($borrow->status == 'Returned') {
            return back()->with('error', 'Book already returned.');
        }

        $today = Carbon::today();
        $fine = 0;

        if ($today->gt(Carbon::parse($borrow->return_date))) {
            $days = Carbon::parse($borrow->return_date)
                ->diffInDays($today);

            $fine = $days * 10;
        }

        $borrow->update([
            'actual_return_date' => $today,
            'status' => 'Returned',
            'fine' => $fine,
        ]);

        $borrow->book->increment('available_quantity');

        return redirect()
            ->route('borrows.index')
            ->with('success', 'Book Returned Successfully.');
    }
}