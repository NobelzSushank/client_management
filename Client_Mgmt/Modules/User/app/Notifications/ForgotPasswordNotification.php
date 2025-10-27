<?php

namespace Modules\User\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Notifications\Messages\MailMessage;

class ForgotPasswordNotification extends Mailable
{
    use Queueable;

    public object $data;

    /**
     * Create a new notification instance.
     */
    public function __construct(object $data)
    {
        $this->data = $data;
    }

    public function build(): ForgotPasswordNotification
    {
        return $this->subject("Reset Password Notification")
            ->view("user::auth.reset_pwd", ["token" => $this->data->token]);
    }
}
