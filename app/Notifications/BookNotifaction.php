<?php

namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookNotifaction extends Notification
{
    use Queueable;

    protected $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Booking Approved',
            'message' => "Your booking for {$this->booking->date} has been approved. Doctor:
                 {$this->booking->doctor_name}",
            'booking_id' => $this->booking->id,
            'doctor_name' => $this->booking->doctor_name,
            'date' => $this->booking->date,
            'time' => $this->booking->time,
        ];
    }
}
