<?php

namespace App\Filament\Resources;

use App\Enums\UserEnum;
use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Infolist; // added new import
use Filament\Infolists\Components\TextEntry;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'User Management';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_admin', false)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        $count = static::getModel()::where('is_admin', false)->count();
        return $count > 10 ? 'warning' : 'success';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->regex('/^[a-zA-Z0-9._%+\-\s]+$/')
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->regex('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/')
                    ->required()
                    ->maxLength(255)
                    ->rule(fn($state, $component) => ($record = $component->getRecord()) && $record->email === $state ? [] : ['unique:users,email'])
                    ->extraAttributes(['autocomplete' => 'off']),
                Forms\Components\DateTimePicker::make('email_verified_at')
                ->native(false)
                ->displayFormat('d/m/Y H:i:s')
                ->extraAttributes(['autocomplete' => 'off']),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->maxLength(255)
                    ->label(fn($component) => $component->getRecord() ? 'Change Password' : 'Password')
                    ->required(fn($state, $component) => $component->getRecord() ? false : true)
                    ->dehydrated(fn ($state) => filled($state)) // only update if field is filled
                    ->extraAttributes(['autocomplete' => 'off']),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->required()
                    ->options([
                       UserEnum::STATUS_ACTIVE->value => UserEnum::STATUS_ACTIVE->label(),
                       UserEnum::STATUS_INACTIVE->value => UserEnum::STATUS_INACTIVE->label(), 
                    ])
                    ->visible(fn ($component) => $component->getRecord() !== null)
                    ->default(UserEnum::STATUS_ACTIVE->value),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\ToggleColumn::make('status')
                    ->label('Status')      
                    ->getStateUsing(function ($record) {
                        return $record->status->value === UserEnum::STATUS_ACTIVE->value;
                    })             
                    ->updateStateUsing(function ($state, $record) {
                        $record->status = $state ? UserEnum::STATUS_ACTIVE->value : UserEnum::STATUS_INACTIVE->value; // updated to use UserEnum
                        $record->save();
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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

    // Add a new infolist method to view user information
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                // Display the user's name, email, email_verified_at and created_at
                TextEntry::make('name')->label('Name'),
                TextEntry::make('email')->label('Email'),
                TextEntry::make('email_verified_at')->label('Verified At')->dateTime(),
                TextEntry::make('created_at')->label('Created At')->dateTime(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_admin', false);
    }
}
