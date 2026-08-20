<?php

namespace App\Domain\Partnerships\Actions;

use App\Domain\Partnerships\Models\PartnerInquiry;

class SubmitPartnerInquiry
{
    public function handle(array $data): PartnerInquiry
    {
        return PartnerInquiry::create($data);
    }
}
