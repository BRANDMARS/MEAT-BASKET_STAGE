<?php
  
namespace App\Mail;
  
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
  
class DemoMail extends Mailable
{
    use Queueable, SerializesModels;
  
    public $mailData;
    public $cuser;
    public $siteinfo;
    public $totalorders;
    public $orderlist;
    public $seller;
  
    /**
     * Create a new message instance.
     */
    public function __construct($mailData,$cuser,$siteinfo,$totalorders,$orderlist,$seller)
    {
        $this->mailData = $mailData;
        $this->cuser = $cuser;
        $this->siteinfo = $siteinfo;
        $this->totalorders = $totalorders;
        $this->orderlist = $orderlist;
        $this->seller = $seller;
    }
  
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Order Booked Successfully Plz Visit Our Store and Get Your Order',
        );
    }
  
    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'layouts.shippingordermail',
        );
    }
  
    /**
     * Get the attachments for the message.
     *
     * @return array

     */
    public function attachments(): array
    {
        return [];
    }
}