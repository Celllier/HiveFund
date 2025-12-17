<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;


class ResetPasswordMail extends Mailable
{

    public $account;
    public $token;

    public function __construct($account, $token)
    {
        $this->account = $account;
        $this->token = $token;
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            subject: 'Password Reset Request'
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.reset-password'
        );
    }
}
