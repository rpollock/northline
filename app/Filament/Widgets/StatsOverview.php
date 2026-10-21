<?php

namespace App\Filament\Widgets;

use App\Models\Cart;
use App\Models\ContactMessage;
use App\Models\EmailSubscriber;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $orderTotal = (float) Order::query()->whereNotIn('status', ['cancelled'])->sum('total');
        $activeBaskets = Cart::query()->where('status', 'active')->count();
        $newMessages = ContactMessage::query()->where('status', 'new')->count();

        return [
            Stat::make('Products', Product::query()->count())
                ->description('Live catalogue items')
                ->icon('heroicon-o-beaker'),
            Stat::make('Orders', Order::query()->count())
                ->description('£'.number_format($orderTotal, 2).' revenue')
                ->icon('heroicon-o-shopping-bag'),
            Stat::make('Active baskets', $activeBaskets)
                ->description(Cart::query()->where('status', 'abandoned')->count().' abandoned')
                ->icon('heroicon-o-shopping-cart'),
            Stat::make('Subscribers', EmailSubscriber::query()->count())
                ->description(User::query()->count().' users · '.$newMessages.' new enquiries')
                ->icon('heroicon-o-envelope'),
        ];
    }
}
