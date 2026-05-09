<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerseMail extends Mailable
{
    use Queueable, SerializesModels;

    public $verse;

    /**
     * Create a new message instance.
     */
    public function __construct($verse)
    {
        $this->verse = $verse;
    }

    public function build()
    {
        return $this->subject('Your Bible Verse')
        ->view('emails.verse', [
            'verse' => $this->verse
        ]);
    }
}
