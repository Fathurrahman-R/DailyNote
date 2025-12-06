<?php

namespace App\Filament\Resources\CatatanHarians\Pages;

use App\Filament\Resources\CatatanHarians\CatatanHarianResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\Auth;

class ManageCatatanHarians extends ManageRecords
{
    protected static string $resource = CatatanHarianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->using(function (array $data) {
                    // Automatically set the current user's ID
                    $data['user_id'] = Auth::id();
                    return $this->getModel()::create($data);
                }),
        ];
    }
}
