<?php
// app/Notifications/SendLoginOTP.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendLoginOTP extends Notification implements ShouldQueue
{
    use Queueable;

    public $otp;
    public $name;

    public function __construct($otp, $name = null)
    {
        $this->otp = $otp;
        $this->name = $name;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $greeting = $this->name ? "Hello {$this->name}!" : "Hello!";
        
        return (new MailMessage)
                    ->subject('Your Login OTP Code')
                    ->greeting($greeting)
                    ->line('We noticed a login attempt to your account.')
                    ->line('Your OTP verification code is:')
                    ->line('**' . $this->otp . '**')
                    ->line('This code will expire in 10 minutes.')
                    ->line('If this was not you, please secure your account immediately.');
    }
}