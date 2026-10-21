<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected ?string $pollingInterval = '30s';

    protected function distinctCount($query, string $column): int
    {
        return (int) (clone $query)->select(DB::raw("COUNT(DISTINCT {$column}) as aggregate"))->value('aggregate');
    }

    protected function getStats(): array
    {
        $todayStart = Carbon::today();
        $weekStart = Carbon::now()->subDays(7);

        $todayQuery = PageView::query()->where('viewed_at', '>=', $todayStart);
        $weekQuery = PageView::query()->where('viewed_at', '>=', $weekStart);
        $liveQuery = PageView::query()->where('viewed_at', '>=', Carbon::now()->subMinutes(5));

        $viewsToday = (clone $todayQuery)->count();
        $visitorsToday = $this->distinctCount($todayQuery, 'visitor_hash');
        $sessionsToday = $this->distinctCount($todayQuery, 'session_id');
        $viewsWeek = (clone $weekQuery)->count();
        $visitorsWeek = $this->distinctCount($weekQuery, 'visitor_hash');
        $live = $this->distinctCount($liveQuery, 'session_id');

        return [
            Stat::make('Live now', $live)
                ->description('Sessions in the last 5 minutes')
                ->icon('heroicon-o-signal'),
            Stat::make('Visitors today', $visitorsToday)
                ->description($sessionsToday.' sessions · '.$viewsToday.' page views')
                ->icon('heroicon-o-users'),
            Stat::make('Page views (7d)', $viewsWeek)
                ->description($visitorsWeek.' unique visitors')
                ->icon('heroicon-o-eye'),
            Stat::make('Total tracked views', PageView::query()->count())
                ->description('All-time storefront page views')
                ->icon('heroicon-o-chart-bar'),
        ];
    }
}
