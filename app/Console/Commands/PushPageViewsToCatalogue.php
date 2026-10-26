<?php

namespace App\Console\Commands;

use App\Models\PageView;
use App\Services\EvoraPageViewClient;
use Illuminate\Console\Command;

class PushPageViewsToCatalogue extends Command
{
    protected $signature = 'page-views:push-to-catalogue';

    protected $description = 'Copy checkout page views into the Evora analytics';

    public function handle(EvoraPageViewClient $client): int
    {
        if (! $client->configured()) {
            $this->error('The Evora catalogue address is missing.');

            return self::FAILURE;
        }

        $pushed = 0;

        PageView::query()
            ->whereNull('synced_to_catalogue_at')
            ->where('viewed_at', '>=', now()->subDays(7))
            ->orderBy('id')
            ->limit(200)
            ->get()
            ->each(function (PageView $view) use ($client, &$pushed): void {
                if ($client->push($view)) {
                    $pushed++;
                }
            });

        $this->info("Copied {$pushed} page views.");

        return self::SUCCESS;
    }
}
