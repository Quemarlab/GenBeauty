<?php

namespace App\Filament\Widgets;

use App\Models\{Enquiry, Post, Subscriber};
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('New enquiries', Enquiry::where('status', 'new')->count())->description('Waiting for a reply')->color('danger'),
            Stat::make('Newsletter subscribers', Subscriber::count())->color('success'),
            Stat::make('Published posts', Post::published()->count())->description(Post::sum('views').' total views'),
        ];
    }
}
