<?php

namespace App\Providers;

use App\Domain\Coding\Contracts\CodeExecutionDriver;
use App\Domain\Coding\Services\DockerCodeExecutionDriver;
use App\Domain\Coding\Services\NullCodeExecutionDriver;
use Illuminate\Support\ServiceProvider;

class CodingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CodeExecutionDriver::class, function () {
            return match (config('coding.driver')) {
                'docker' => $this->app->make(DockerCodeExecutionDriver::class),
                default => $this->app->make(NullCodeExecutionDriver::class),
            };
        });
    }
}
