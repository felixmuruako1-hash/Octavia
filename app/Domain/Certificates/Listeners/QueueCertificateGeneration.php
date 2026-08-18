<?php

namespace App\Domain\Certificates\Listeners;

use App\Domain\Certificates\Jobs\GenerateCertificate;
use App\Domain\Learning\Events\CourseCompleted;

class QueueCertificateGeneration
{
    public function handle(CourseCompleted $event): void
    {
        GenerateCertificate::dispatch($event->progress);
    }
}
