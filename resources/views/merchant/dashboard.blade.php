@extends('layouts.app')

@section('title', 'Dashboard Merchant')

@section('content')
<div class="analytics-page">
    <div class="analytics-heading">
        <div>
            <div class="analytics-eyebrow"><span class="eyebrow-dot"></span> MERCHANT OVERVIEW</div>
            <h1 class="analytics-title">Dashboard <span>analytics.</span></h1>
            <p class="analytics-subtitle">Pantau pertumbuhan toko dan dampak baik yang kamu ciptakan bersama Replate.</p>
        </div>
        <div class="analytics-actions">
            <a href="{{ route('merchant.products.index') }}" class="analytics-ghost-btn">Kelola produk <span>↗</span></a>
            <a href="{{ route('merchant.products.create') }}" class="analytics-primary-btn"><span>＋</span> Tambah produk</a>
        </div>
    </div>

    <div class="period-row">
        <div>
            <p class="analytics-section-label">PERFORMA TOKO</p>
            <h2 class="analytics-section-title">{{ $data['label'] }}</h2>
        </div>
        <div class="period-switch" aria-label="Pilih periode analytics">
            <a href="{{ route('merchant.dashboard', ['period' => 'week']) }}" class="{{ $period === 'week' ? 'active' : '' }}">Minggu</a>
            <a href="{{ route('merchant.dashboard', ['period' => 'month']) }}" class="{{ $period === 'month' ? 'active' : '' }}">Bulan</a>
            <a href="{{ route('merchant.dashboard', ['period' => 'year']) }}" class="{{ $period === 'year' ? 'active' : '' }}">Tahun</a>
        </div>
    </div>

    <section class="analytics-kpis">
        <article class="analytics-kpi kpi-revenue">
            <div class="kpi-topline"><span class="kpi-icon">↗</span><span class="kpi-caption">TOTAL OMZET</span><span class="kpi-period">{{ $data['label'] }}</span></div>
            <div class="kpi-number">Rp{{ number_format($revenue, 0, ',', '.') }}</div>
            <div class="kpi-bottom">
                @if ($growth !== null)
                    <span class="growth-pill {{ $growth >= 0 ? 'positive' : 'negative' }}">{{ $growth >= 0 ? '↗' : '↘' }} {{ number_format(abs($growth), 1, ',', '.') }}%</span>
                    <span class="kpi-compare">vs {{ $data['comparison'] }}</span>
                @else
                    <span class="kpi-compare">Belum ada data pembanding</span>
                @endif
            </div>
        </article>
        <article class="analytics-kpi">
            <div class="kpi-topline"><span class="kpi-icon pale-icon">▤</span><span class="kpi-caption">PESANAN SELESAI</span></div>
            <div class="kpi-number">{{ number_format($orders, 0, ',', '.') }}</div>
            <div class="kpi-bottom"><span class="kpi-compare">Pesanan selesai pada periode ini</span></div>
        </article>
        <article class="analytics-kpi">
            <div class="kpi-topline"><span class="kpi-icon pale-icon">◎</span><span class="kpi-caption">RATA-RATA PESANAN</span></div>
            <div class="kpi-number">Rp{{ number_format($averageOrderValue, 0, ',', '.') }}</div>
            <div class="kpi-bottom"><span class="kpi-compare">Omzet dibagi jumlah pesanan</span></div>
        </article>
        <article class="analytics-kpi">
            <div class="kpi-topline"><span class="kpi-icon pale-icon">♧</span><span class="kpi-caption">UNIT TERSALURKAN</span></div>
            <div class="kpi-number">{{ number_format($unitsSold, 0, ',', '.') }}</div>
            <div class="kpi-bottom"><span class="kpi-compare">Produk tersalurkan ke customer</span></div>
        </article>
    </section>

    <section class="analytics-main-grid">
        <article class="analytics-panel revenue-panel">
            <div class="panel-heading">
                <div>
                    <p class="analytics-section-label">REVENUE OVERVIEW</p>
                    <h2 class="panel-title">Tren omzet</h2>
                    <p class="panel-subtitle">Perbandingan dengan {{ strtolower($data['comparison']) }}. Hanya pesanan selesai yang dihitung.</p>
                </div>
                <div class="chart-legend">
                    <span><i class="legend-current"></i> Periode ini</span>
                    <span><i class="legend-previous"></i> Periode lalu</span>
                </div>
            </div>
            <div class="chart-wrap">
                <div class="chart-y-labels">
                    <span>Rp{{ number_format($chartMax, 0, ',', '.') }}</span>
                    <span>Rp{{ number_format($chartMax * .75, 0, ',', '.') }}</span>
                    <span>Rp{{ number_format($chartMax * .5, 0, ',', '.') }}</span>
                    <span>Rp{{ number_format($chartMax * .25, 0, ',', '.') }}</span>
                    <span>Rp0</span>
                </div>
                <div class="chart-plot">
                    <svg class="revenue-svg" viewBox="0 0 720 230" role="img" aria-label="Grafik perbandingan omzet {{ strtolower($data['label']) }} dengan {{ strtolower($data['comparison']) }}" preserveAspectRatio="none">
                        @foreach ([0, .25, .5, .75, 1] as $line)
                            <line x1="0" y1="{{ 12 + (206 * $line) }}" x2="720" y2="{{ 12 + (206 * $line) }}" class="chart-gridline" />
                        @endforeach
                        <path d="{{ $previousPath }}" class="chart-line previous-line" />
                        <path d="{{ $currentPath }}" class="chart-line current-line" />
                        @foreach ($chartPoints as $point)
                            <circle cx="{{ $point['x'] }}" cy="{{ $point['previousY'] }}" r="3.5" class="chart-point previous-point" />
                            <circle cx="{{ $point['x'] }}" cy="{{ $point['currentY'] }}" r="4.5" class="chart-point current-point" />
                        @endforeach
                    </svg>
                    <div class="chart-x-labels">
                        @foreach ($chartPoints as $point)
                            <span>{{ $point['label'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="chart-insight">
                <span class="insight-spark">✳</span>
                @if ($peak)
                    <p>Omzet tertinggi tercatat pada <strong>{{ $peak['label'] }}</strong> sebesar <strong>Rp{{ number_format($peak['current'], 0, ',', '.') }}</strong>.</p>
                @else
                    <p>Belum ada pesanan selesai pada periode ini.</p>
                @endif
            </div>
        </article>

        <article class="analytics-panel impact-panel">
            <div class="impact-top">
                <div>
                    <p class="analytics-section-label">POSITIVE IMPACT</p>
                    <h2 class="panel-title">Dampak baikmu</h2>
                </div>
                <span class="impact-leaf">♧</span>
            </div>
            <div class="impact-number">{{ number_format($unitsSold, 0, ',', '.') }} <small>unit</small></div>
            <p class="impact-description">Produk makanan surplus yang berhasil tersalurkan ke customer.</p>
            <div class="impact-divider"></div>
            <div class="impact-stat">
                <span class="impact-stat-icon">♻</span>
                <div><strong>{{ number_format($orders, 0, ',', '.') }} pesanan</strong><small>selesai pada periode ini</small></div>
            </div>
            <p class="impact-footnote">Dihitung hanya dari pesanan berstatus selesai.</p>
        </article>
    </section>

    <section class="analytics-lower-grid">
        <article class="analytics-panel products-panel">
            <div class="panel-heading">
                <div><p class="analytics-section-label">PRODUCT PERFORMANCE</p><h2 class="panel-title">Produk terlaris</h2></div>
                <a href="{{ route('merchant.products.index') }}" class="analytics-text-link">Kelola produk <span>↗</span></a>
            </div>
            <div class="top-products-list">
                @forelse ($topProducts as $index => $product)
                    <div class="top-product-row">
                        <span class="product-rank">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="top-product-info"><strong>{{ $product['name'] }}</strong><small>{{ $product['category'] }}</small></div>
                        <div class="top-product-sales"><strong>{{ number_format($product['units'], 0, ',', '.') }} unit</strong><small>Rp{{ number_format($product['revenue'], 0, ',', '.') }}</small></div>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-stone-500">Belum ada produk terjual pada periode ini.</p>
                @endforelse
            </div>
        </article>

        <article class="analytics-panel insight-panel">
            <div class="panel-heading">
                <div><p class="analytics-section-label">SMART INSIGHTS</p><h2 class="panel-title">Ringkasan performa</h2></div>
            </div>
            <div class="sales-insight-item">
                <span class="sales-insight-icon green">↗</span>
                <div>
                    <strong>{{ $growth !== null && $growth >= 0 ? 'Performa tumbuh positif' : 'Performa perlu perhatian' }}</strong>
                    <p>Omzet {{ $growth === null ? 'belum memiliki pembanding.' : (($growth >= 0 ? 'naik ' : 'turun ').number_format(abs($growth), 1, ',', '.').'% dibanding '.strtolower($data['comparison']).'.') }}</p>
                </div>
            </div>
            <div class="sales-insight-item">
                <span class="sales-insight-icon cream">✦</span>
                <div>
                    <strong>Periode paling produktif</strong>
                    <p>{{ $peak ? $peak['label'].' menjadi titik omzet tertinggi dalam periode ini.' : 'Belum tersedia, belum ada pesanan selesai.' }}</p>
                </div>
            </div>
            <div class="sales-insight-item">
                <span class="sales-insight-icon mint">♡</span>
                <div><strong>{{ number_format($unitsSold, 0, ',', '.') }} unit tersalurkan</strong><p>Setiap produk yang terjual membantu mengurangi makanan terbuang.</p></div>
            </div>
        </article>
    </section>

    <section class="analytics-panel recent-panel">
        <div class="panel-heading">
            <div><p class="analytics-section-label">LATEST ACTIVITY</p><h2 class="panel-title">Pesanan terbaru</h2><p class="panel-subtitle">Lima pesanan terakhir untuk produk kamu.</p></div>
            <a href="{{ route('merchant.orders.index') }}" class="analytics-text-link">Lihat semua pesanan <span>↗</span></a>
        </div>

        @if (count($recentOrders) === 0)
            <p class="py-8 text-center text-sm text-stone-500">Belum ada pesanan masuk.</p>
        @else
            <div class="orders-table-wrap">
                <table class="analytics-orders-table">
                    <thead><tr><th>ID PESANAN</th><th>CUSTOMER</th><th>RINGKASAN</th><th>TANGGAL</th><th>TOTAL</th><th>STATUS</th></tr></thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td class="order-id">{{ $order['id'] }}</td>
                                <td class="order-customer">{{ $order['customer'] }}</td>
                                <td>{{ $order['items'] }}</td>
                                <td class="order-date">{{ $order['time'] }}</td>
                                <td class="order-total">Rp{{ number_format($order['total'], 0, ',', '.') }}</td>
                                <td><span class="order-demo-status {{ $order['tone'] }}">{{ $order['status'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mobile-demo-orders">
                @foreach ($recentOrders as $order)
                    <div class="mobile-demo-order">
                        <div><strong>{{ $order['customer'] }}</strong><small>{{ $order['id'] }} · {{ $order['time'] }}</small><small>{{ $order['items'] }}</small></div>
                        <div class="mobile-order-end"><strong>Rp{{ number_format($order['total'], 0, ',', '.') }}</strong><span class="order-demo-status {{ $order['tone'] }}">{{ $order['status'] }}</span></div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection