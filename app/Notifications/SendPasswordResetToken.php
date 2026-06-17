<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendPasswordResetToken extends Notification
{
    public $token;
    public $userName;

    public function __construct($token, $userName = 'User')
    {
        $this->token = $token;
        $this->userName = $userName;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $resetUrl = route('password.reset', ['token' => $this->token]);

        return (new MailMessage)
            ->subject('Reset Your Password - Laundry Shop')
            ->greeting("Hello {$this->userName}!")
            ->line('You are receiving this email because we received a password reset request for your account.')
            ->action('Reset Password', $resetUrl)
            ->line('This password reset link will expire in 60 minutes.')
            ->line('If you did not request a password reset, no further action is required.')
            ->salutation('Best regards,'."\n".'Laundry Shop Team');
    }
}
