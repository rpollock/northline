<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TopPagesOverview extends Widget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.top-pages-overview';

    protected ?string $pollingInterval = '60s';

    protected function getViewData(): array
    {
        $since = Carbon::now()->subDays(7);

        $pages = PageView::query()
            ->select([
                'path',
                DB::raw('COUNT(*) as views_count'),
                DB::raw('COUNT(DISTINCT visitor_hash) as visitors_count'),
                DB::raw('MAX(viewed_at) as last_viewed_at'),
            ])
            ->where('viewed_at', '>=', $since)
            ->groupBy('path')
            ->orderByDesc('views_count')
            ->limit(12)
            ->get();

        $recent = PageView::query()
            ->orderByDesc('viewed_at')
            ->limit(20)
            ->get();

        return [
            'pages' => $pages,
            'recent' => $recent,
        ];
    }
}
