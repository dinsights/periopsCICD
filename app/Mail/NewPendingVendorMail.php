<?php

namespace App\Mail;

use App\Models\PendingVendor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewPendingVendorMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pendingVendor;

    public function __construct(PendingVendor $pendingVendor)
    {
        $this->pendingVendor = $pendingVendor;
    }

    public function build()
    {
        return $this->subject('New Vendor Pending Approval')
            ->view('emails.new_pending_vendor')
            ->with([
                'vendorName'   => $this->pendingVendor->vendor_name,
                'vendorType'   => $this->pendingVendor->vendorType->name ?? '',
                'physician'    => $this->pendingVendor->physician->name ?? '',
                'createdAt'    => $this->pendingVendor->created_at,
            ]);
    }
}
