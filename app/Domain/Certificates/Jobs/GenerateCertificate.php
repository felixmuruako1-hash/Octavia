<?php

namespace App\Domain\Certificates\Jobs;

use App\Domain\Certificates\Events\CertificateIssued;
use App\Domain\Certificates\Models\Certificate;
use App\Domain\Cohorts\Models\CohortEnrollment;
use App\Domain\Learning\Models\CourseProgress;
use App\Domain\Media\Models\Media;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * CourseCompleted -> queue certificate generation (prompt.md §17/§32).
 * PDF rendering never happens on a request thread.
 */
class GenerateCertificate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public CourseProgress $progress)
    {
        $this->queue = 'notifications';
    }

    public function handle(): void
    {
        $existing = Certificate::where(['user_id' => $this->progress->user_id, 'course_id' => $this->progress->course_id])->first();

        if ($existing) {
            return;
        }

        // Belt-and-braces only: cohort-course completion is already
        // structurally impossible without payment (a locked week-3+ module
        // blocks the lesson-complete endpoint itself), so this should never
        // actually trip — it exists purely to withhold a certificate rather
        // than paper over the anomaly if data is ever hand-edited.
        if ($this->progress->course->is_cohort_exclusive) {
            $paid = CohortEnrollment::where('user_id', $this->progress->user_id)
                ->where('course_id', $this->progress->course_id)
                ->whereNotNull('paid_at')
                ->exists();

            if (! $paid) {
                return;
            }
        }

        $number = 'OCT-'.now()->format('Y').'-'.Str::upper(Str::random(8));

        $pdf = Pdf::loadView('certificates.pdf', [
            'user' => $this->progress->user,
            'course' => $this->progress->course,
            'certificateNumber' => $number,
            'issuedAt' => now(),
        ]);

        $path = "certificates/{$number}.pdf";
        Storage::disk('media')->put($path, $pdf->output(), 'private');

        $media = Media::create([
            'owner_id' => $this->progress->user_id,
            'disk' => 'media',
            'path' => $path,
            'mime_type' => 'application/pdf',
            'size' => Storage::disk('media')->size($path),
            'original_name' => "{$number}.pdf",
            'visibility' => 'private',
        ]);

        $certificate = Certificate::create([
            'user_id' => $this->progress->user_id,
            'course_id' => $this->progress->course_id,
            'certificate_number' => $number,
            'media_id' => $media->id,
            'issued_at' => now(),
        ]);

        CertificateIssued::dispatch($certificate);
    }
}
