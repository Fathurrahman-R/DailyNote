<?php

namespace App\Filament\Resources\CatatanHarians;

use App\Filament\Resources\CatatanHarians\Pages\ManageCatatanHarians;
use App\Models\CatatanHarian;
use App\Models\Kategori;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Actions\HeaderActionsPosition;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Support\Facades\Auth;

class CatatanHarianResource extends Resource
{
    protected static ?string $model = CatatanHarian::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $recordTitleAttribute = 'Catatan Harian';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->columnSpanFull()
                    ->required(),
                Textarea::make('isi')
                    ->rows(10)
                    ->required()
                    ->columnSpanFull(),
                // Use the foreign key field and relationship for kategori, and scope options to current user
                Select::make('kategori_id')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama')
                    ->native(false)
                    ->options(fn () => Kategori::query()
                        ->where('user_id', Auth::id())
                        ->pluck('nama', 'id'))
                    ->required(),
                DatePicker::make('tanggal')
                    ->native(false)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Catatan Harian')
            ->columns([
                Split::make([
                    Stack::make([
                        TextColumn::make('judul')
                            ->size(TextSize::Large)
                            ->searchable()
                            ->weight(FontWeight::Bold),
                        TextColumn::make('isi')
                            ->searchable()
                            ->wrap(),
                    ]),
                    Stack::make([
                        TextColumn::make('kategori.nama')
                            ->badge()
                            ->alignCenter()
                            ->size(TextSize::Large),
                        TextColumn::make('tanggal')
                            ->alignCenter()
                            ->date('j M Y')
                    ]),
                ])->visibleFrom('md'),
                //mobile
                Stack::make([
                    TextColumn::make('judul')
                        ->size(TextSize::Large)
                        ->searchable()
                        ->weight(FontWeight::Bold),
                    TextColumn::make('isi')
                        ->searchable()
                        ->wrap(),
                    Stack::make([
                        TextColumn::make('kategori.nama')
                            ->badge()
                            ->alignEnd()
                            ->size(TextSize::Large),
                        TextColumn::make('tanggal')
                            ->alignEnd()
                            ->date('j M Y')
                    ]),
                ])->hiddenFrom('md'),
            ])
            ->filters([
                SelectFilter::make('kategori_id')
                    ->native(false)
                    ->options(fn () => Kategori::query()
                        ->where('user_id', Auth::id())
                        ->pluck('nama', 'id'))
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    // Scope records shown in the resource to the authenticated user
    public static function getEloquentQuery(): EloquentBuilder
    {
        /** @var EloquentBuilder $query */
        $query = parent::getEloquentQuery();

        return $query->where('user_id', Auth::id());
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCatatanHarians::route('/'),
        ];
    }
}
