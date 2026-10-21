<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Storefront traffic</x-slot>
        <x-slot name="description">Top pages (7 days) and latest visitors — similar to Shopify analytics overview.</x-slot>

        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <h3 class="mb-3 text-sm font-semibold text-gray-950 dark:text-white">Top pages</h3>
                <div class="overflow-hidden rounded-xl ring-1 ring-gray-950/5 dark:ring-white/10">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-white/5 dark:text-gray-400">
                            <tr>
                                <th class="px-3 py-2">Page</th>
                                <th class="px-3 py-2">Views</th>
                                <th class="px-3 py-2">Visitors</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                            @forelse ($pages as $page)
                                <tr>
                                    <td class="px-3 py-2 font-medium text-gray-950 dark:text-white">{{ $page->path }}</td>
                                    <td class="px-3 py-2">{{ number_format($page->views_count) }}</td>
                                    <td class="px-3 py-2">{{ number_format($page->visitors_count) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-3 py-4 text-gray-500">No page views yet. Browse the storefront to start collecting data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h3 class="mb-3 text-sm font-semibold text-gray-950 dark:text-white">Recent views</h3>
                <div class="overflow-hidden rounded-xl ring-1 ring-gray-950/5 dark:ring-white/10">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500 dark:bg-white/5 dark:text-gray-400">
                            <tr>
                                <th class="px-3 py-2">When</th>
                                <th class="px-3 py-2">Page</th>
                                <th class="px-3 py-2">Device</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                            @forelse ($recent as $view)
                                <tr>
                                    <td class="px-3 py-2 whitespace-nowrap text-gray-500">{{ $view->viewed_at?->format('d M H:i') }}</td>
                                    <td class="px-3 py-2 font-medium text-gray-950 dark:text-white">
                                        {{ $view->path }}
                                        @if ($view->utm_source)
                                            <div class="text-xs font-normal text-gray-500">utm: {{ $view->utm_source }}@if($view->utm_campaign)/{{ $view->utm_campaign }}@endif</div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $view->device }} · {{ $view->browser }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-3 py-4 text-gray-500">Waiting for the first storefront visit.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
