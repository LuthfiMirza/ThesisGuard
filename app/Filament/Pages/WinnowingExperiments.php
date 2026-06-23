<?php

namespace App\Filament\Pages;

use App\Models\WinnowingExperimentRun;
use BackedEnum;
use Filament\Pages\Page;

class WinnowingExperiments extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Eksperimen Winnowing';

    protected static ?string $title = 'Statistik Eksperimen Winnowing';

    protected static ?int $navigationSort = 30;

    protected string $view = 'filament.pages.winnowing-experiments';

    public function latestRun(): ?WinnowingExperimentRun
    {
        return WinnowingExperimentRun::query()->with('cases')->latest()->first();
    }

    public function runs()
    {
        return WinnowingExperimentRun::query()->latest()->limit(10)->get();
    }
}
