<?php

namespace App\Livewire;

use App\Models\CatatanHarian;
use App\Models\Kurikulum;
use Filament\Support\Facades\FilamentColor;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '10s';
    protected function getStats(): array
    {
        $first = CatatanHarian::query()
            ->where('user_id', Auth::id())
            ->select(DB::raw('YEAR(tanggal) as tahun'))
            ->orderBy('tahun', 'asc')
            ->first();
        $year = now()->year;
        $yearBefore = $year-1;

        $before = CatatanHarian::query()
            ->where('user_id', Auth::id())
            ->select(DB::raw('YEAR(tanggal) as tahun, count(id) as jumlah'))
            ->whereYear('tanggal', $yearBefore)->groupBy('tahun')->first();

        $after = CatatanHarian::query()
            ->where('user_id', Auth::id())
            ->select(DB::raw('YEAR(tanggal) as tahun, count(id) as jumlah'))
            ->whereYear('tanggal', $year)->groupBy('tahun')->first();

        $beforeJumlah = $before->jumlah??0;
        $afterJumlah = $after->jumlah??0;
        $trend = $afterJumlah - $beforeJumlah;
        $trendAbs = abs($trend);

        $all = CatatanHarian::query()->where('user_id', Auth::id())->count();

        $this_year = CatatanHarian::query()
            ->where('user_id', Auth::id())
            ->whereYear('tanggal', $year)
            ->count();

        $icon  = $trend > 0
            ? 'heroicon-m-arrow-trending-up'
            : ($trend < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus');

        $color = $trend > 0
            ? 'success'
            : ($trend < 0 ? 'danger' : 'gray');

        $desc = $trend > 0
            ? "Lebih banyak {$trendAbs} dari tahun sebelumnya"
            : ($trend < 0
                ? "Lebih sedikit {$trendAbs} dari tahun sebelumnya"
                : 'Sama seperti tahun sebelumnya');

        return [
            Stat::make('Total Catatan (All)', "{$all}")
                ->description($first ? "Catatan sejak {$first->tahun}" : 'Belum ada catatan')
                ->descriptionIcon(Heroicon::CalendarDateRange)
                ->color('success'),
            Stat::make("Total Catatan {$year}", "{$this_year}")
                ->description($desc)
                ->descriptionIcon($icon)
                ->color($color),
        ];
    }
    protected function getColumns(): int|array|null
    {
        return 2;
    }
}
