<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;

class ContactFormMail extends Mailable {
    use Queueable, SerializesModels;

    protected $name, $email, $message, $recipientEmail;

    /**
     * Create a new message instance.
     *
     * @param string
     * @param string
     * @param string
     * @param string
     */

    public function __construct($name, $email, $message, $recipientEmail) {
        $this->name           = $name;
        $this->email          = $email;
        $this->message        = $message;
        $this->recipientEmail = $recipientEmail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build() {
        $name    = $this->name;
        $email   = $this->email;
        $content = $this->message;

        return $this
            ->from(Config::get('mail.from.address'))
            ->to($this->recipientEmail)
            ->view('emails.contactForm', compact('name', 'email', 'content'));
    }
}
