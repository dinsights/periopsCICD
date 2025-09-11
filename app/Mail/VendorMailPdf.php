<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorMailPdf extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;
    public $pdfContent;

    public function __construct($mailData, $pdfContent = null)
    {
        $this->mailData   = $mailData;
        $this->pdfContent = $pdfContent;
    }

    public function build()
    {
        $email = $this->subject($this->mailData['title'])
                      ->from('no-reply@periOpOrtho.com') // ✅ sender email
                      ->html(
                          "<p>{$this->mailData['body']}</p>
                           <p>{$this->mailData['message']}</p>
                           <p>Thanks,<br>Team periOp Ortho</p>" 
                      );

        // ✅ Attach PDF if provided
        if ($this->pdfContent) {
            $email->attachData($this->pdfContent, 'vendor_order.pdf', [
                'mime' => 'application/pdf',
            ]);
        }
        // dd($email);
        return $email;
    }
}
