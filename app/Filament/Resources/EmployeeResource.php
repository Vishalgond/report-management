<?php

namespace App\Filament\Resources;

use App\Enums\UserEnum;
use App\Filament\Resources\EmployeeResource\Pages;
use App\Models\City;
use App\Models\Employee;
use App\Models\State;
use App\Models\User; // added import for the User model
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;


class EmployeeResource extends Resource
{
    protected static ?string $model = Employee::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?string $recordTitleAttribute = 'user.name';

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        return $record->user->name;
    }

    // New helper method to get the model count once per call.
    private static function countModel(): int
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadge(): ?string
    {
        return self::countModel() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }

    // Add the method below to eager load the 'user' relation so form data is pre-filled on edit
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('user');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('User Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->regex('/^[a-zA-Z0-9._%+\-\s]+$/')
                            ->maxLength(255)
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\TextInput::make('email')
                            ->required()
                            ->maxLength(255)
                            ->rule(function (callable $get, $livewire) {
                                if ($livewire instanceof \App\Filament\Resources\EmployeeResource\Pages\EditEmployee) {
                                    $userId = $livewire->record->user->id ?? null;
                                    return "unique:users,email,{$userId}";
                                }
                                // On creation, skip unique validation if record already exists to avoid revalidation error.
                                if ($livewire instanceof \App\Filament\Resources\EmployeeResource\Pages\CreateEmployee && $livewire->record) {
                                    return null;
                                }
                                return "unique:users,email";
                            })
                            ->email()
                            ->regex('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/')
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\DatePicker::make('date_of_birth')
                            ->label('Date of Birth')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->maxDate(now()->subYears(5))
                            ->minDate(now()->subYears(70))                    
                            ->required()
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->maxLength(255)
                            ->required(fn($livewire) => $livewire instanceof \App\Filament\Resources\EmployeeResource\Pages\CreateEmployee)
                            ->label(fn($livewire) => $livewire instanceof \App\Filament\Resources\EmployeeResource\Pages\EditEmployee ? 'Change Password' : 'Password')
                            ->extraAttributes(['autocomplete' => 'off']),

                    ])->columns(2),
                Forms\Components\Section::make('Account Details')
                ->schema([
                    Forms\Components\DatePicker::make('date_hired')
                        ->label('Date Hired')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->required()
                        ->extraAttributes(['autocomplete' => 'off']),
                    Forms\Components\Select::make('department_id')
                        ->label('Department')
                        ->relationship(name: 'department', titleAttribute: 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->extraAttributes(['autocomplete' => 'off']),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->required(fn ($component) => (bool) $component->getRecord())
                        ->options([
                            UserEnum::STATUS_ACTIVE->value   => UserEnum::STATUS_ACTIVE->label(),
                            UserEnum::STATUS_INACTIVE->value => UserEnum::STATUS_INACTIVE->label(),
                        ]),
                    Forms\Components\Select::make('roles')
                        ->label('Role')
                        ->options(\Spatie\Permission\Models\Role::all()->pluck('name', 'name')->toArray())
                        ->searchable()
                        ->multiple()
                        ->preload()
                        ->required()
                        ->extraAttributes(['autocomplete' => 'off']),

    
                ])->columns(2),
                Forms\Components\Section::make('Address')
                    ->schema([
                        Forms\Components\Select::make('country_id')
                            ->relationship(name: 'country', titleAttribute: 'name')
                            ->label('Country')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (Set $set) {
                                $set('state_id', null);
                                $set('city_id', null);
                            })
                            ->required()
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\Select::make('state_id')
                            ->label('State')
                            ->options(fn(Get $get): Collection => State::query()
                                ->where('country_id', $get('country_id'))
                                ->pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn(Set $set) => $set('city_id', null))
                            ->required()
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\Select::make('city_id')
                            ->label('City')
                            ->options(fn(Get $get): Collection => City::query()
                                ->where('state_id', $get('state_id'))
                                ->pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\TextInput::make('address')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\TextInput::make('zip_code')
                            ->required()
                            ->rules([
                                'regex:/^(?=.*\d)[A-Za-z0-9]+$/'
                            ])
                            ->maxLength(255)
                            ->extraAttributes(['autocomplete' => 'off']),

                    ])->columns(3),


            ]);
    }



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->sortable()
                    ->searchable(),
                // new badge column for user's role
                Tables\Columns\TextColumn::make('user.roles.name')
                    ->label('Role')
                    ->badge()
                    ->colors(['primary']),
                    Tables\Columns\TextColumn::make('department.name')
                        ->label('Department')
                        ->badge()
                        ->colors(['info']),
                Tables\Columns\TextColumn::make('country.name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('state.name')
                ->toggleable(isToggledHiddenByDefault: true)
                ->sortable()
                ->searchable(),
                Tables\Columns\TextColumn::make('city.name')
                ->toggleable(isToggledHiddenByDefault: true)
                ->sortable()
                ->searchable(),
                    Tables\Columns\ToggleColumn::make('user.status')
                    ->label('Status')      
                    ->getStateUsing(function ($record) {
                        return $record->user->status->value === UserEnum::STATUS_ACTIVE->value;
                    })             
                    ->updateStateUsing(function ($state, $record) {
                        $record->user->status = $state ? UserEnum::STATUS_ACTIVE->value : UserEnum::STATUS_INACTIVE->value;
                        $record->user->save();
                    }),
                Tables\Columns\TextColumn::make('address')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->wrap()
                    ->extraAttributes(['style' => 'white-space: normal; word-break: break-all;']),
                Tables\Columns\TextColumn::make('zip_code')
                ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_of_birth')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('date_hired')
                ->toggleable(isToggledHiddenByDefault: true)
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('Department')
                    ->relationship('department', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Filter by Department')
                    ->indicator('Department'),
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from'),
                        DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_from'] ?? null) {
                            $indicators['created_from'] = 'Created from ' . Carbon::parse($data['created_from'])->toFormattedDateString();
                        }
                        if ($data['created_until'] ?? null) {
                            $indicators['created_until'] = 'Created until ' . Carbon::parse($data['created_until'])->toFormattedDateString();
                        }

                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Employee deleted.')
                            ->body('The Employee deleted successfully.')
                    )
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('User Details')
                    ->description('Basic user details')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Name:')
                            ->icon('heroicon-o-user'),
                        TextEntry::make('user.email')
                            ->label('Email:')
                            ->icon('heroicon-o-envelope'),
                        TextEntry::make('date_of_birth')
                            ->label('Date of Birth:')
                            ->icon('heroicon-o-calendar')
                            ->date(),
                    ]),
                Section::make('Account Details')
                    ->description('Basic user details')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('date_hired')
                            ->label('Date Hired:')
                            ->icon('heroicon-o-calendar')
                            ->date(),
                        TextEntry::make('department.name')
                            ->label('Department:')
                            ->icon('heroicon-o-building-office'),
                        TextEntry::make('user.roles.name')
                            ->label('Role:')
                            ->icon('heroicon-o-check-badge')
                            ->badge()
                            ->columnSpan(2)
                            ,
                ]),
                Section::make('Address')
                    ->description('Location and affiliation details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('country.name')
                            ->label('Country:')
                            ->icon('heroicon-o-globe-americas'),
                        TextEntry::make('state.name')
                            ->label('State:')
                            ->icon('heroicon-o-map'),
                        TextEntry::make('city.name')
                            ->label('City:')
                            ->icon('heroicon-o-map-pin'),
                        
                        TextEntry::make('address')
                            ->label('Address:')
                            ->icon('heroicon-o-home'),
                        TextEntry::make('zip_code')
                            ->label('ZIP Code:')
                            ->icon('heroicon-o-hashtag'),
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmployees::route('/'),
            'create' => Pages\CreateEmployee::route('/create'),
            //'view' => Pages\ViewEmployee::route('/{record}'),
            'edit' => Pages\EditEmployee::route('/{record}/edit'),
        ];
    }
}
