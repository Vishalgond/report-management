<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RequestResource\Pages;
use App\Filament\Resources\RequestResource\RelationManagers;
use App\Models\Request;
use App\Models\RequestActivity;
use App\Models\RequestTeam;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\SelectColumn;
use Throwable;

class RequestResource extends Resource
{
    protected static ?string $model = Request::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('request_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_by')
                    ->getStateUsing(function ($record) {
                        return new HtmlString("
                    <p><strong>Name:</strong> " . e($record->user->name) . "</p>
                    <p><strong>Email:</strong> " . e($record->user->email) . "</p>
                    <p><strong>Phone:</strong> " . e($record->user->getMeta('phone')) . "</p>
                    <p><strong>Address:</strong> " . e($record->user->full_address) . "</p>
                    ");
                    }),
                SelectColumn::make('status')
                    ->options([
                        'requested' => 'Requested',
                        'pending' => 'Pending',
                        'inprogress' => 'In Progress',
                        'hold' => 'Hold',
                        'completed' => 'Completed',
                        'cancle' => 'Cancle',
                    ])

                    ->afterStateUpdated(function ($record, $state) {
                        $if_exist = RequestTeam::where('user_id', auth()->id())->where('request_id', $record->id)->first();
                        if (!$if_exist) {
                            RequestTeam::create([
                                'request_id' => $record->id,
                                'user_id' => auth()->id(),
                            ]);
                        }

                        RequestActivity::AddActivity($record->id, "Request status changed to $record->status_title by " . auth()->user()->name);

                        Notification::make()
                            ->title('Status updated successfully.')
                            ->success()
                            ->send();
                    }),

                    SelectColumn::make('publicly')
                    ->options([
                        'yes' => 'Yes',
                        'no' => 'No',
                    ])

                    ->afterStateUpdated(function ($record, $state) {
                        $if_exist = RequestTeam::where('user_id', auth()->id())->where('request_id', $record->id)->first();
                        if (!$if_exist) {
                            RequestTeam::create([
                                'request_id' => $record->id,
                                'user_id' => auth()->id(),
                            ]);
                        }

                        RequestActivity::AddActivity($record->id, "Request status changed to $record->status_title by " . auth()->user()->name);

                        Notification::make()
                            ->title('Status updated successfully.')
                            ->success()
                            ->send();
                    }),
                Tables\Columns\TextColumn::make('short_description')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([

                Action::make('viewProgress')
                    ->icon('heroicon-o-cursor-arrow-rays')
                    ->label('Progress')
                    ->disabledForm()
                    ->modalHeading('Report Progress')
                    ->modalContent(fn ($record) => view('filament.modals.details', [
                        'activity' => $record->activity,
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),

                Action::make('viewMessage')
                    ->icon('heroicon-o-photo')
                    ->label('Attachments')
                    ->disabledForm()
                    ->modalHeading('Attachments')
                    ->modalContent(fn ($record) => view('filament.modals.attachments', [
                        'images' => $record->all_attachments,
                    ]))
                    ->modalWidth('3xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),

                Action::make('team')
                    ->label('Team')
                    ->icon('heroicon-o-user-group')
                    ->action(function ($record, array $data) {
                        // $record->users()->sync($data['users']);

                        RequestActivity::AddActivity($record->id, "Team menber updated by " . auth()->user()->name);

                        Notification::make()
                            ->title('Team menber updated successfully.')
                            ->success()
                            ->send();
                    })
                    ->form([
                        Forms\Components\Select::make('users')
                            ->label('Select Team Members')
                            ->multiple()
                            ->relationship('users', 'name')
                            ->searchable()
                            ->preload()
                            ->default(fn($record) => $record->users->pluck('id')->toArray())
                    ])
                    ->modalHeading('Manage Team Members')
                    ->modalSubmitActionLabel('Save Changes')
                    ->modalWidth('xl'),

                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Request Info')
                    ->schema([
                        TextEntry::make('request_id')->label('Request ID'),
                        TextEntry::make('title')->label('Title'),
                        TextEntry::make('status_title')->label('Status'),
                        TextEntry::make('created_at')->label('Created At'),
                        TextEntry::make('short_description')->label('Short Description'),
                    ])->columns(2),
                Section::make('Details')
                    ->schema([
                        TextEntry::make('description')->label('Description'),
                    ])->columns(1),
                Section::make('Request By')
                    ->schema([
                        TextEntry::make('user.name')->label('Name'),
                        TextEntry::make('user.email')->label('Email'),
                        TextEntry::make('user.full_address')->label('Address'),
                    ])->columns(2)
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
            'index' => Pages\ListRequests::route('/'),
            // 'create' => Pages\CreateRequest::route('/create'),
            // 'edit' => Pages\EditRequest::route('/{record}/edit'),
        ];
    }
}
