<?php
// app/Notifications/BookingStatusUpdated.php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage; // You can remove if not using email
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client; // Import Twilio Client

class BookingStatusUpdated extends Notification
{
    use Queueable;

    protected $booking;
    protected $newStatus;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($booking, $newStatus)
    {
        $this->booking = $booking;
        $this->newStatus = $newStatus;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['twilio_whatsapp']; // Define a custom channel
    }

    /**
     * Send the WhatsApp message.
     *
     * @param  mixed  $notifiable
     * @return void
     */
    public function toTwilioWhatsapp($notifiable)
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.auth_token');
        $from = config('services.twilio.whatsapp_from');

        $twilio = new Client($sid, $token);

        $message = "Your booking (ID: {$this->booking->id}) has been {$this->newStatus}.";
        if ($this->newStatus === 'confirmed') {
            $message .= " We look forward to seeing you!";
        } elseif ($this->newStatus === 'cancelled') {
            $message .= " Please contact us if you have any questions.";
        }

        try {
            $twilio->messages->create(
                "whatsapp:{$notifiable->phone_number}", // To
                [
                    "from" => $from,
                    "body" => $message,
                ]
            );
        } catch (\Exception $e) {
            Log::error("Failed to send WhatsApp message: " . $e->getMessage());
            // Optionally, handle the error gracefully, e.g., send an internal notification
        }
    }
}
