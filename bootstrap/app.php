<?php

use App\Console\Commands\IndexAcademicRepositoryCommand;
use App\Console\Commands\EvaluateWinnowingCommand;
use App\Console\Commands\ExportWinnowingExperimentCsvCommand;
use App\Console\Commands\RunWinnowingExperimentCommand;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        EvaluateWinnowingCommand::class,
        ExportWinnowingExperimentCsvCommand::class,
        IndexAcademicRepositoryCommand::class,
        RunWinnowingExperimentCommand::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
