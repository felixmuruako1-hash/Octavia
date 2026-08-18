<?php

namespace App\Domain\Notifications\Listeners;

use App\Domain\Certificates\Events\CertificateIssued;
use App\Domain\Notifications\Notifications\CertificateIssuedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCertificateIssuedNotification implements ShouldQueue
{
    public function handle(CertificateIssued $event): void
    {
        $event->certificate->user->notify(new CertificateIssuedNotification($event->certificate));
    }
}
