<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Filament\Resources\ContactResource\RelationManagers;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Notifications\ContactReplyNotification;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\Action;
use Illuminate\Support\HtmlString;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Facades\Validator;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Notification as FacadesNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Throwable;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Contact Management';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count() ?: null;
    }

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
                Tables\Columns\TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('message')
                    ->searchable()
                    ->limit(1000),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('viewMessage')
                    ->icon('heroicon-o-eye')
                    ->label('View')
                    ->disabledForm()
                    ->modalHeading('Full Information')
                    ->modalContent(fn($record) => new HtmlString("
                    <p><strong>Name:</strong> " . e($record->name) . "</p>
                    <p><strong>Email:</strong> " . e($record->email) . "</p>
                    <p><strong>Phone:</strong> " . e($record->phone) . "</p>
                    <p><strong>Message:</strong> " . e($record->message) . "</p>
                    <p><strong>Total Reply:</strong> " . e($record->reply->count()) . "</p>
                    "))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),

                Action::make('viewReply')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->label('View Reply')
                    ->badge(fn(Model $record) => $record->reply->count())
                    ->modalHeading('Replies')
                    ->modalContent(fn($record) => new HtmlString(count($record->reply) > 0
                        ? "<table class='w-full border-collapse border border-gray-300 mt-4'>
                        <thead>
                            <tr>
                                <th class='border border-gray-300 px-3 py-2'>#</th>
                                <th class='border border-gray-300 px-3 py-2'>Subject</th>
                                <th class='border border-gray-300 px-3 py-2'>Message</th>
                            </tr>
                        </thead>
                        <tbody> " . $record->reply->map(
                            fn($item, $index) => "
                                <tr>
                                    <td class='border border-gray-300 px-3 py-2'>" . ($index + 1) . "</td>
                                    <td class='border border-gray-300 px-3 py-2'>" . e($item->subject) . "</td>
                                    <td class='border border-gray-300 px-3 py-2'>" . e($item->message) . "</td>
                                </tr>"
                        )->implode('') . "
                        </tbody>
                    </table>" : "<p>No replies yet.</p>"))
                    ->form([
                        TextInput::make('subject')
                            ->label('Subject')
                            ->required()
                            ->minLength(2)
                            ->maxLength(150)
                            ->placeholder('Enter subject')
                            ->extraAttributes(['autocomplete' => 'off']),
                        Textarea::make('reply')
                            ->label('Reply Message')
                            ->required()
                            ->minLength(5)
                            ->maxLength(1000)
                            ->rows(4)
                            ->placeholder('Enter reply message...')
                            ->extraAttributes(['autocomplete' => 'off']),
                    ])->action(function (array $data, $record) {
                        try {
                            Validator::make($data, [
                                'subject' => 'required|string|min:3|max:150',
                                'reply' => 'required|string|min:5|max:1000',
                            ])->validate();
                            ContactReply::create([
                                'contact_id' => $record->id,
                                'subject' => $data['subject'],
                                'message' => $data['reply'],
                            ]);
                            FacadesNotification::route('mail', $record->email)->notify(new ContactReplyNotification($record, $data['subject'], $data['reply']));
                            Notification::make()
                                ->title('Reply Sent')
                                ->success()
                                ->send();
                        } catch (ValidationException $e) {
                            $error = collect($e->errors())->flatten()->first();
                            Notification::make()
                                ->title('Validation Error')
                                ->body($error)
                                ->danger()
                                ->send();
                            throw $e;
                        } catch (Throwable $e) {
                            Notification::make()
                                ->title('Error')
                                ->body('Something went wrong: ' . $e->getMessage())
                                ->danger()
                                ->send();
                            throw $e;
                        }
                    })
                    ->modalCancelActionLabel('Close'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListContacts::route('/'),
            // 'create' => Pages\CreateContact::route('/create'),
            // 'edit' => Pages\EditContact::route('/{record}/edit'),
        ];
    }
}
