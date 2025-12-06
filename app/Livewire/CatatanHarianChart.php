<?php

namespace App\Livewire;

use App\Models\CatatanHarian;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CatatanHarianChart extends ChartWidget
{
    use ChartWidget\Concerns\HasFiltersSchema;
    protected ?string $heading = 'Catatan Harian Chart';
    protected int | string | array $columnSpan = 2;
    protected ?string $pollingInterval = '10s';

    protected function getData(): array
    {
        $startDate = $this->filters['startDate']??null;
        $endDate = $this->filters['endDate']??null;
        $query = CatatanHarian::with(
            [
                'kategori'=> function ($q) {
                    $q->select('id', 'nama');
                }
            ])
            ->select(DB::raw("COUNT(id) as jumlah, kategori_id"))
            ->where('user_id', Auth::id());

        if ($startDate && $endDate) {
            $query->whereBetween('tanggal', [$startDate, $endDate]);
        }

        $data = $query->groupBy('kategori_id')->orderBy('jumlah','desc')->get();
        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Catatan Harian per Kategori',
                    'data' => $data->map(fn ($item) => $item->jumlah),
                ]
            ],
            'labels'=>$data->map(fn ($item) => $item->kategori->nama)->all()
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
    protected function getOptions(): array|RawJs|null
    {
        return [
            'indexAxis'=>'y',
            'categoryPercentage'=>1.0,
            'barPercentage'=>0.5,
        ];
    }

    public function filtersSchema(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('startDate')
                ->label('Tanggal Mulai')
                ->displayFormat('j M Y')
                ->native(false)
                ->closeOnDateSelection()
                ->default(now()->startOfMonth()),
            DatePicker::make('endDate')
                ->label('Tanggal Akhir')
                ->displayFormat('j M Y')
                ->native(false)
                ->closeOnDateSelection()
                ->default(now()),
        ]);
    }
}
