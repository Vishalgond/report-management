<?php

namespace App\Filament\Resources\EmployeeResource\Pages;

use App\Filament\Resources\EmployeeResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditEmployee extends EditRecord
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Employee updated.')
            ->body('The Employee updated successfully.');
    }

    protected function afterSave(): void
    {
        $record = $this->record;
        $state = $this->form->getState();
        if (isset($state['roles'])) {
            $record->user->syncRoles($state['roles']);
        }
    }
    
    // New method to update user record before saving the form data.
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($this->record) {
            $user = $this->getUser($this->record);
            $user->update([
                'name'  => $data['name'] ?? $user->name,
                'email' => $data['email'] ?? $user->email,
                'status' => $data['status'] ?? $user->status,
            ]);
        }
        return $data;
    }

    // Updated method to merge user data into form fill data on edit.
    protected function mutateFormDataBeforeFills(array $data, ?Model $record = null): array
    {
        if ($record) {
            $user = $this->getUser($record);
            $data['name']  = $user->name;
            $data['email'] = $user->email;
            $data['status'] = $user->status;
            $data['roles'] = method_exists($user, 'getRoleNames')
                                ? $user->getRoleNames()->toArray()
                                : [];
        }
        return $data;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return $this->mutateFormDataBeforeFills($data, $this->record);
    }
    
    // Private helper to load and return the user for a given record.
    private function getUser(Model $record): object
    {
        if (! $record->relationLoaded('user')) {
            $record->load('user');
        }
        return $record->user;
    }
}
