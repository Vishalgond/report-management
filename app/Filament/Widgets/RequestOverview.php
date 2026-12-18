<?php

namespace App\Filament\Widgets;

use App\Models\Request;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RequestOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $requests = Request::query();
        return [
            Stat::make('Total Requests', $requests->count()),
            Stat::make('Total Requested Requests', $requests->where('status', 'requested')->count()),
            Stat::make('Total In Progress Requests', $requests->where('status', 'inprogress')->count()),
            Stat::make('Total Hold Requests', $requests->where('status', 'hold')->count()),
            Stat::make('Total Pending Requests', $requests->where('status', 'pending')->count()),
            Stat::make('Total Cancle Requests', $requests->where('status', 'cancle')->count()),
            Stat::make('Total Completed Requests', $requests->where('status', 'completed')->count()),
            Stat::make('Total Publicly Requests', $requests->where('publicly', 'yes')->count()),
            Stat::make('Total Not Publicly Requests', $requests->where('publicly', 'no')->count()),
        ];
    }
}
