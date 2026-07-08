<?php

namespace App\Mail;

use App\Models\Borrow;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookBorrowedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Borrow $borrow;
    public Book $book;
    public Member $member;

    /**
     * Create a new message instance.
     */
    public function __construct(Borrow $borrow, Book $book, Member $member)
    {
        $this->borrow = $borrow;
        $this->book = $book;
        $this->member = $member;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Book Borrowed Successfully')
                    ->view('emails.book_borrowed');
    }
}