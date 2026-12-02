<?php

namespace App\Filament\Widgets;

use App\Models\{Booking, Enquiry, Payment, Post, Subscriber};
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return (bool) auth()->user()?->hasAnyRole(['admin', 'manager', 'accountant']);
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Pending bookings', Booking::where('status', 'pending')->count())->description(Booking::whereDate('event_date', '>=', today())->where('status', 'confirmed')->count().' confirmed upcoming')->color('warning'),
            Stat::make('Received this month', rwf(Payment::where('status', 'completed')->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount')))->description(rwf(Booking::where('status', '!=', 'cancelled')->sum('total') - Booking::where('status', '!=', 'cancelled')->sum('paid_amount')).' outstanding')->color('success'),
            Stat::make('New enquiries', Enquiry::where('status', 'new')->count())->description('Waiting for a reply')->color('danger'),
            Stat::make('Newsletter subscribers', Subscriber::count())->color('success'),
            Stat::make('Published posts', Post::published()->count())->description(Post::sum('views').' total views'),
        ];
    }
}
