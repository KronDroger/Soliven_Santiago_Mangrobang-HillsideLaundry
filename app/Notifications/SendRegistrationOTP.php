<?php
// app/Notifications/SendRegistrationOTP.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendRegistrationOTP extends Notification 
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
                    ->subject('Verify Your Email - OTP Code')
                    ->greeting($greeting)
                    ->line('Thank you for registering with us!')
                    ->line('Your OTP verification code is:')
                    ->line('**' . $this->otp . '**')
                    ->line('This code will expire in 10 minutes.')
                    ->line('If you did not create an account, no further action is required.');
    }
}