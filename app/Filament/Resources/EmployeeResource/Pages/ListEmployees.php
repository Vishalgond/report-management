<?php

namespace App\Filament\Resources\EmployeeResource\Pages;

use App\Enums\UserEnum;
use App\Filament\Resources\EmployeeResource;
use App\Models\Employee;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use \Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListEmployees extends ListRecords
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
    public function getTabs(): array
    {
        return [
            'All' => Tab::make(),
            'Active' => Tab::make()
            ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('user', fn($query) => $query->where('status', UserEnum::STATUS_ACTIVE->value)))
            ->badge(Employee::query()->whereHas('user', fn($query) => $query->where('status', UserEnum::STATUS_ACTIVE->value))->count())
            ->badgeColor(UserEnum::STATUS_ACTIVE->color()),

            'Inactive' => Tab::make()
            ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('user', fn($query) => $query->where('status', UserEnum::STATUS_INACTIVE->value)))
            ->badge(Employee::query()->whereHas('user', fn($query) => $query->where('status', UserEnum::STATUS_INACTIVE->value))->count())
            ->badgeColor(UserEnum::STATUS_INACTIVE->color()),
        ];
    }
}
