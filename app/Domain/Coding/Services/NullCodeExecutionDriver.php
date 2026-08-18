<?php

namespace App\Domain\Coding\Services;

use App\Domain\Coding\Contracts\CodeExecutionDriver;
use App\Domain\Coding\Contracts\CodeExecutionResult;
use App\Domain\Coding\Models\CodeSubmission;

/**
 * Safe-by-default driver: executes nothing. Used whenever no isolated
 * execution backend (Docker worker, external sandbox service) is
 * configured, so the platform never silently falls back to running
 * learner-submitted code on the host. Ships as the default so a fresh
 * deployment is safe until an operator deliberately wires up a real
 * sandbox via CODE_EXECUTION_DRIVER.
 */
class NullCodeExecutionDriver implements CodeExecutionDriver
{
    public function run(CodeSubmission $submission): CodeExecutionResult
    {
        return CodeExecutionResult::unavailable(
            'No isolated code execution backend is configured for this environment. '.
            'Set CODE_EXECUTION_DRIVER to a real sandbox (docker, external service) to enable running submissions.'
        );
    }
}
