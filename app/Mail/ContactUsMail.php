<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content; 
use Illuminate\Mail\Mailables\Envelope; 
use Illuminate\Queue\SerializesModels;

class ContactUsMail extends Mailable
{
    use Queueable, SerializesModels;

   
    public $data; 

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data) 
    {
        $this->data = $data;
    }
    

    
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->data['subject'], 
            from: new \Illuminate\Mail\Mailables\Address($this->data['email'], $this->data['name']), 
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contact-us', 
            with: [
                'data' => $this->data, 
            ],
        );
    }
    
}