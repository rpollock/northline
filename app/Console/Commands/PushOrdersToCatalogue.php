<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\EvoraOrderClient;
use Illuminate\Console\Command;

class PushOrdersToCatalogue extends Command
{
    protected $signature = 'orders:push-to-catalogue';

    protected $description = 'Copy checkout orders into the Evora catalogue admin';

    public function handle(EvoraOrderClient $client): int
    {
        if (! $client->configured()) {
            $this->error('Set CATALOGUE_URL and COUPON_API_TOKEN before copying orders.');

            return self::FAILURE;
        }

        $pushed = 0;
        $failed = 0;

        Order::query()->orderBy('id')->each(function (Order $order) use ($client, &$pushed, &$failed): void {
            if ($client->push($order)) {
                $pushed++;
                $this->line($order->order_number);

                return;
            }

            $failed++;
            $this->error('Could not copy '.$order->order_number);
        });

        $this->info("Copied {$pushed} orders.");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
