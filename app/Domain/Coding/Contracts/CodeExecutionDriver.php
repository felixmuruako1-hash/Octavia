<?php

namespace App\Domain\Coding\Contracts;

use App\Domain\Coding\Models\CodeSubmission;

/**
 * The seam prompt.md §14 requires: Laravel never executes untrusted
 * code itself, it only ever calls one of these. Every implementation
 * runs in a queue worker (never PHP-FPM), and every implementation must
 * itself execute the untrusted code somewhere properly isolated
 * (container, microVM, external sandbox service) — this interface just
 * defines the contract, it grants no exemption from that rule.
 */
interface CodeExecutionDriver
{
    public function run(CodeSubmission $submission): CodeExecutionResult;
}
