@extends('admin.layouts.app')

@section('title', 'Analytics')
@section('page-title', 'Analytics')

@php
    $eventsPerSession = $data['unique_sessions'] > 0
        ? round($data['total_clicks'] / $data['unique_sessions'], 1)
        : 0;
    $shopViewShare = $data['total_clicks'] > 0
        ? round(($data['shop_views'] / $data['total_clicks']) * 100)
        : 0;
    $pageViewShare = $data['total_clicks'] > 0
        ? round(($data['page_views'] / $data['total_clicks']) * 100)
        : 0;
    $maxShopViews = $data['popular_shops']->max('view_count') ?: 1;
@endphp

@section('content')
<div class="analytics-page space-y-8">
    {{-- Page header + toolbar --}}
    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
        <div class="min-w-0">
            <span class="analytics-badge inline-flex items-center gap-1.5 mb-3">
                <i class="fas fa-chart-line text-[10px]"></i>
                Insights &amp; Growth
            </span>
            <h1 class="text-[26px] font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.625px] leading-[1.23]">Click analytics</h1>
            <p class="mt-2 text-sm font-medium text-[#615d59] max-w-lg">
                Storefront interactions — shop detail views and page views for the last {{ $days }} days.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
            <div class="analytics-segment" role="group" aria-label="Time period">
                @foreach([7 => '7d', 30 => '30d', 90 => '90d', 365 => '1y'] as $value => $label)
                    <button type="button"
                            class="analytics-segment-btn {{ (int) $days === $value ? 'active' : '' }}"
                            onclick="changePeriod({{ $value }})"
                            aria-pressed="{{ (int) $days === $value ? 'true' : 'false' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
            <a href="{{ route('admin.analytics.export', ['days' => $days]) }}"
               class="inline-flex items-center justify-center px-4 py-2 text-[15px] font-semibold text-[rgba(0,0,0,0.95)] bg-black/[0.05] border border-black/10 rounded-[4px] hover:bg-black/[0.08] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#097fe8] focus-visible:ring-offset-2 transition-all duration-200 active:scale-[0.98]">
                <i class="fas fa-download mr-2 text-[#615d59] text-sm"></i>
                Export CSV
            </a>
        </div>
    </div>

    {{-- Hero metric --}}
    <div class="analytics-hero dashboard-card p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.125px] text-[#615d59]">Total events</p>
                <p class="analytics-metric-hero tabular-nums mt-1">{{ number_format($data['total_clicks']) }}</p>
                <p class="mt-2 text-sm font-medium text-[#a39e98]">
                    {{ number_format($data['shop_views']) }} shop views · {{ number_format($data['page_views']) }} page views
                </p>
            </div>
            <div class="flex flex-wrap gap-3 sm:justify-end">
                <div class="analytics-stat-pill">
                    <span class="analytics-stat-pill__label">Users</span>
                    <span class="analytics-stat-pill__value tabular-nums">{{ number_format($data['unique_users']) }}</span>
                </div>
                <div class="analytics-stat-pill">
                    <span class="analytics-stat-pill__label">Sessions</span>
                    <span class="analytics-stat-pill__value tabular-nums">{{ number_format($data['unique_sessions']) }}</span>
                </div>
                <div class="analytics-stat-pill">
                    <span class="analytics-stat-pill__label">Per session</span>
                    <span class="analytics-stat-pill__value tabular-nums">{{ $eventsPerSession }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Overview grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach([
            ['label' => 'Unique users', 'value' => $data['unique_users'], 'icon' => 'fa-users', 'hint' => 'Logged-in or identified'],
            ['label' => 'Unique sessions', 'value' => $data['unique_sessions'], 'icon' => 'fa-layer-group', 'hint' => 'Distinct browsing sessions'],
            ['label' => 'Events / session', 'value' => $eventsPerSession, 'icon' => 'fa-chart-line', 'hint' => 'Average depth per visit'],
            ['label' => 'Shop views', 'value' => $data['shop_views'], 'icon' => 'fa-store', 'hint' => 'Detail page opens'],
        ] as $card)
            <div class="dashboard-card p-5 group transition-all duration-200 hover:shadow-[0px_6px_22px_rgba(0,0,0,0.05)]">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-[#615d59]">{{ $card['label'] }}</p>
                        <p class="analytics-metric-card tabular-nums mt-1">{{ is_float($card['value']) ? number_format($card['value'], 1) : number_format($card['value']) }}</p>
                        <p class="mt-2 text-xs font-medium text-[#a39e98]">{{ $card['hint'] }}</p>
                    </div>
                    <div class="w-11 h-11 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center shrink-0 group-hover:brightness-[0.98] transition-all">
                        <i class="fas {{ $card['icon'] }} text-[#0075de]"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Event breakdown --}}
    <section class="analytics-warm-panel rounded-[12px] border border-black/10 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
            <div>
                <h2 class="text-[22px] font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px] leading-[1.27]">Event breakdown</h2>
                <p class="text-sm font-medium text-[#615d59] mt-1">How activity splits between shop and page views</p>
            </div>
            @if($data['total_clicks'] > 0)
                <span class="analytics-badge self-start sm:self-center">{{ number_format($data['total_clicks']) }} total</span>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="dashboard-card p-5">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-11 h-11 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center shrink-0">
                        <i class="fas fa-store text-[#0075de]"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Shop views</p>
                        <p class="text-xs font-medium text-[#a39e98]">Detail page opens</p>
                    </div>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tabular-nums shrink-0">{{ number_format($data['shop_views']) }}</p>
                </div>
                <div class="h-1.5 bg-black/[0.06] rounded-full overflow-hidden" aria-hidden="true">
                    <div class="h-full bg-[#0075de] rounded-full transition-all duration-500" style="width: {{ max($shopViewShare, $data['shop_views'] > 0 ? 4 : 0) }}%"></div>
                </div>
                <p class="mt-2 text-xs font-medium text-[#615d59] tabular-nums">{{ $shopViewShare }}% of events</p>
            </div>

            <div class="dashboard-card p-5">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-11 h-11 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center shrink-0">
                        <i class="fas fa-file-alt text-[#0075de]"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">Page views</p>
                        <p class="text-xs font-medium text-[#a39e98]">General navigation</p>
                    </div>
                    <p class="text-2xl font-bold text-[rgba(0,0,0,0.95)] tabular-nums shrink-0">{{ number_format($data['page_views']) }}</p>
                </div>
                <div class="h-1.5 bg-black/[0.06] rounded-full overflow-hidden" aria-hidden="true">
                    <div class="h-full bg-[#097fe8] rounded-full transition-all duration-500" style="width: {{ max($pageViewShare, $data['page_views'] > 0 ? 4 : 0) }}%"></div>
                </div>
                <p class="mt-2 text-xs font-medium text-[#615d59] tabular-nums">{{ $pageViewShare }}% of events</p>
            </div>
        </div>
    </section>

    {{-- Top shops --}}
    <div class="dashboard-card overflow-hidden">
        <div class="px-6 py-5 border-b border-black/10 bg-[#fafafa] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-[22px] font-bold text-[rgba(0,0,0,0.95)] tracking-[-0.25px] leading-[1.27]">Top shops</h2>
                <p class="text-xs font-medium text-[#a39e98] mt-1">Most viewed listings in this period</p>
            </div>
            @if($data['popular_shops']->isNotEmpty())
                <span class="analytics-badge self-start sm:self-center">{{ $data['popular_shops']->count() }} ranked</span>
            @endif
        </div>

        @if($data['popular_shops']->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="w-14 h-14 mx-auto bg-[#f6f5f4] rounded-[12px] border border-black/10 flex items-center justify-center mb-4">
                    <i class="fas fa-store text-[#a39e98] text-xl"></i>
                </div>
                <p class="text-sm font-semibold text-[rgba(0,0,0,0.95)]">No shop views yet</p>
                <p class="text-sm font-medium text-[#a39e98] mt-1 max-w-sm mx-auto">Views appear here when customers open shop detail pages on the storefront.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="analytics-table w-full text-sm">
                    <thead>
                        <tr class="border-b border-black/10">
                            <th class="px-6 py-3 text-left text-xs font-semibold text-[#615d59] uppercase tracking-[0.125px] w-14">Rank</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-[#615d59] uppercase tracking-[0.125px]">Shop</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-[#615d59] uppercase tracking-[0.125px]">Views</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-[#615d59] uppercase tracking-[0.125px] hidden sm:table-cell">Users</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-[#615d59] uppercase tracking-[0.125px] hidden md:table-cell">Sessions</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-[#615d59] uppercase tracking-[0.125px] w-36">Share</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['popular_shops'] as $i => $shop)
                            @php $share = round(($shop->view_count / $maxShopViews) * 100); @endphp
                            <tr class="analytics-table-row border-b border-black/[0.06] last:border-b-0">
                                <td class="px-6 py-4">
                                    <span class="analytics-rank {{ $i < 3 ? 'analytics-rank--top' : '' }}">{{ $i + 1 }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 bg-[#f2f9ff] rounded-[8px] border border-black/10 flex items-center justify-center shrink-0">
                                            <i class="fas fa-store text-[#0075de] text-xs"></i>
                                        </div>
                                        <span class="font-semibold text-[rgba(0,0,0,0.95)] truncate max-w-[220px]">{{ $shop->shop_name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-[rgba(0,0,0,0.95)] tabular-nums">{{ number_format($shop->view_count) }}</td>
                                <td class="px-6 py-4 text-right text-[#615d59] tabular-nums hidden sm:table-cell">{{ number_format($shop->unique_users) }}</td>
                                <td class="px-6 py-4 text-right text-[#615d59] tabular-nums hidden md:table-cell">{{ number_format($shop->unique_sessions) }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <div class="w-20 h-1.5 bg-black/[0.06] rounded-full overflow-hidden hidden sm:block">
                                            <div class="h-full bg-[#0075de] rounded-full" style="width: {{ $share }}%"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-[#615d59] tabular-nums w-8 text-right">{{ $share }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* DESIGN.md — analytics page */
    .analytics-page .dashboard-card {
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        box-shadow:
            0px 4px 18px rgba(0, 0, 0, 0.04),
            0px 2.025px 7.84688px rgba(0, 0, 0, 0.027),
            0px 0.8px 2.925px rgba(0, 0, 0, 0.02),
            0px 0.175px 1.04062px rgba(0, 0, 0, 0.01);
    }

    .analytics-badge {
        padding: 4px 10px;
        background: #f2f9ff;
        color: #097fe8;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.125px;
        border-radius: 9999px;
        line-height: 1.33;
    }

    .analytics-segment {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        padding: 4px;
        background: #f6f5f4;
        border-radius: 8px;
        border: 1px solid rgba(0, 0, 0, 0.06);
        gap: 4px;
    }

    .analytics-segment-btn {
        min-width: 44px;
        padding: 8px 14px;
        font-size: 14px;
        font-weight: 600;
        color: #615d59;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .analytics-segment-btn:hover {
        color: rgba(0, 0, 0, 0.95);
        background: rgba(0, 0, 0, 0.04);
    }

    .analytics-segment-btn.active {
        background: #ffffff;
        color: rgba(0, 0, 0, 0.95);
        border-color: rgba(0, 0, 0, 0.1);
        box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.01);
    }

    .analytics-segment-btn:focus-visible {
        outline: 2px solid #097fe8;
        outline-offset: 2px;
    }

    .analytics-hero {
        background: linear-gradient(135deg, #ffffff 0%, #f6f5f4 100%);
    }

    .analytics-metric-hero {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1;
        letter-spacing: -0.625px;
        color: rgba(0, 0, 0, 0.95);
        font-feature-settings: "lnum" 1;
    }

    .analytics-metric-card {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1.1;
        letter-spacing: -0.25px;
        color: rgba(0, 0, 0, 0.95);
        font-feature-settings: "lnum" 1;
    }

    .analytics-stat-pill {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 10px 14px;
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        min-width: 88px;
    }

    .analytics-stat-pill__label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.125px;
        color: #a39e98;
    }

    .analytics-stat-pill__value {
        font-size: 1.25rem;
        font-weight: 700;
        color: rgba(0, 0, 0, 0.95);
        margin-top: 2px;
        font-feature-settings: "lnum" 1;
    }

    .analytics-warm-panel {
        background: #f6f5f4;
    }

    .analytics-table-row {
        transition: background-color 0.15s ease;
    }

    .analytics-table-row:hover {
        background: rgba(0, 0, 0, 0.015);
    }

    .analytics-rank {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        font-size: 12px;
        font-weight: 600;
        color: #615d59;
        background: #f6f5f4;
        border: 1px solid rgba(0, 0, 0, 0.06);
        border-radius: 9999px;
    }

    .analytics-rank--top {
        background: #f2f9ff;
        color: #097fe8;
        border-color: rgba(9, 127, 232, 0.15);
    }

    @media (min-width: 640px) {
        .analytics-metric-hero {
            font-size: 3rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function changePeriod(days) {
        const url = new URL(window.location.href);
        url.searchParams.set('days', days);
        window.location.href = url.toString();
    }
</script>
@endpush
