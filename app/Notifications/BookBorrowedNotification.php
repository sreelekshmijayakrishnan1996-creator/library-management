<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookBorrowedNotification extends Notification
{
    use Queueable;

    protected $bookTitle;

    public function __construct($bookTitle)
    {
        $this->bookTitle = $bookTitle;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [

            'title' => 'Book Borrowed',

            'message' => 'You borrowed "' . $this->bookTitle . '" successfully.'

        ];
    }
}