<?php

namespace App\Domain\Coding\Contracts;

class CodeExecutionResult
{
    public function __construct(
        public readonly bool $passed,
        public readonly string $status,
        public readonly ?string $stdout = null,
        public readonly ?string $stderr = null,
        public readonly ?int $runtimeMs = null,
        public readonly ?array $testResults = null,
        public readonly ?string $error = null,
    ) {}

    public static function unavailable(string $message): self
    {
        return new self(passed: false, status: 'unavailable', error: $message);
    }
}
