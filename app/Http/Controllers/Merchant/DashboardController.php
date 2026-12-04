<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === 'merchant', 403);

        $merchantId = $request->user()->id;

        $period = $request->query('period', 'week');
        if (! in_array($period, ['week', 'month', 'year'], true)) {
            $period = 'week';
        }

        $now = now();

        if ($period === 'week') {
            $start = $now->copy()->startOfWeek();
            $end = $start->copy()->endOfWeek();
            $prevStart = $start->copy()->subWeek();
            $prevEnd = $prevStart->copy()->endOfWeek();
            $label = 'Minggu ini';
            $comparison = 'Minggu lalu';
            $labels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            $bucket = fn (Carbon $d) => $d->dayOfWeekIso - 1;
        } elseif ($period === 'month') {
            $start = $now->copy()->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $prevStart = $start->copy()->subMonthNoOverflow()->startOfMonth();
            $prevEnd = $prevStart->copy()->endOfMonth();
            $label = 'Bulan ini';
            $comparison = 'Bulan lalu';
            $labels = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];
            $bucket = fn (Carbon $d) => min(3, intdiv($d->day - 1, 7));
        } else {
            $start = $now->copy()->startOfYear();
            $end = $start->copy()->endOfYear();
            $prevStart = $start->copy()->subYear();
            $prevEnd = $prevStart->copy()->endOfYear();
            $label = 'Tahun ini';
            $comparison = 'Tahun lalu';
            $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $bucket = fn (Carbon $d) => $d->month - 1;
        }

        $count = count($labels);
        $revenueBy = array_fill(0, $count, 0);
        $previousBy = array_fill(0, $count, 0);
        $ordersBy = array_fill(0, $count, 0);
        $unitsBy = array_fill(0, $count, 0);
        $byProduct = [];

        // Hanya order completed dan hanya produk milik merchant ini.
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->where('orders.status', 'completed')
            ->where('products.user_id', $merchantId)
            ->whereBetween('orders.created_at', [$prevStart, $end])
            ->get([
                'order_items.quantity',
                'order_items.price',
                'orders.created_at as ordered_at',
                'products.name as product_name',
                'categories.name as category_name',
            ]);

        foreach ($rows as $row) {
            $date = Carbon::parse($row->ordered_at);
            $amount = (float) $row->price * (int) $row->quantity;
            $i = $bucket($date);

            if ($date->betweenIncluded($start, $end)) {
                $revenueBy[$i] += $amount;
                $ordersBy[$i] += 1;
                $unitsBy[$i] += (int) $row->quantity;

                $key = $row->product_name;
                $byProduct[$key] ??= ['name' => $key, 'category' => $row->category_name ?? '-', 'units' => 0, 'revenue' => 0];
                $byProduct[$key]['units'] += (int) $row->quantity;
                $byProduct[$key]['revenue'] += (int) round($amount);
            } else {
                $previousBy[$i] += $amount;
            }
        }

        $data = [
            'label' => $label,
            'comparison' => $comparison,
            'labels' => $labels,
            'revenue' => $revenueBy,
            'previous' => $previousBy,
            'orders' => $ordersBy,
            'units' => $unitsBy,
        ];

        $revenue = array_sum($revenueBy);
        $previousRevenue = array_sum($previousBy);
        $orders = array_sum($ordersBy);
        $unitsSold = array_sum($unitsBy);
        $growth = $previousRevenue > 0 ? (($revenue - $previousRevenue) / $previousRevenue) * 100 : null;

        $chartMax = max(array_merge($revenueBy, $previousBy));
        $chartMax = max(1, (int) (ceil($chartMax / 100000) * 100000));
        $chartWidth = 720;
        $chartHeight = 230;
        $pad = 12;
        $chartPoints = [];
        foreach ($labels as $i => $lbl) {
            $x = $count === 1 ? $chartWidth / 2 : $pad + ($i * (($chartWidth - 2 * $pad) / ($count - 1)));
            $chartPoints[] = [
                'label' => $lbl,
                'x' => round($x, 2),
                'currentY' => round($chartHeight - $pad - (($revenueBy[$i] / $chartMax) * ($chartHeight - 2 * $pad)), 2),
                'previousY' => round($chartHeight - $pad - (($previousBy[$i] / $chartMax) * ($chartHeight - 2 * $pad)), 2),
                'current' => $revenueBy[$i],
                'previous' => $previousBy[$i],
            ];
        }

        $currentPath = collect($chartPoints)->map(fn ($p, $i) => ($i ? 'L' : 'M').$p['x'].','.$p['currentY'])->implode(' ');
        $previousPath = collect($chartPoints)->map(fn ($p, $i) => ($i ? 'L' : 'M').$p['x'].','.$p['previousY'])->implode(' ');
        $peak = $revenue > 0 ? collect($chartPoints)->sortByDesc('current')->first() : null;

        $topProducts = collect($byProduct)
            ->sortByDesc('units')
            ->take(5)
            ->map(fn ($p) => $p + ['symbol' => mb_strtoupper(mb_substr($p['name'], 0, 1))])
            ->values()
            ->all();

        $statusMap = [
            'pending' => ['Menunggu', 'pending'],
            'confirmed' => ['Diproses', 'process'],
            'completed' => ['Selesai', 'done'],
            'cancelled' => ['Dibatalkan', 'cancelled'],
        ];

        $recentOrders = Order::query()
            ->whereHas('items.product', fn ($q) => $q->where('user_id', $merchantId))
            ->with(['customer', 'items.product'])
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(function ($order) use ($statusMap) {
                $item = $order->items->first();
                $raw = (string) $order->getRawOriginal('status');
                [$text, $tone] = $statusMap[$raw] ?? [$raw, 'pending'];

                return [
                    'id' => '#'.$order->id,
                    'customer' => $order->customer?->name ?? '-',
                    'items' => ($item?->product?->name ?? 'Produk').' × '.($item?->quantity ?? 0),
                    'total' => (float) $order->total_price,
                    'status' => $text,
                    'tone' => $tone,
                    'time' => $order->created_at->translatedFormat('d M Y, H:i'),
                ];
            })
            ->all();

        return view('merchant.dashboard', [
            'period' => $period,
            'data' => $data,
            'revenue' => $revenue,
            'previousRevenue' => $previousRevenue,
            'orders' => $orders,
            'unitsSold' => $unitsSold,
            'averageOrderValue' => $orders > 0 ? (int) round($revenue / $orders) : 0,
            'growth' => $growth,
            'chartMax' => $chartMax,
            'chartPoints' => $chartPoints,
            'currentPath' => $currentPath,
            'previousPath' => $previousPath,
            'peak' => $peak,
            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
        ]);
    }
}