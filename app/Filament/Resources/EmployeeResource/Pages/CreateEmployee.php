<?php

namespace App\Filament\Resources\EmployeeResource\Pages;

use App\Filament\Resources\EmployeeResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\User;
use App\Notifications\OnEmployeeRegistration;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class CreateEmployee extends CreateRecord
{
    protected static string $resource = EmployeeResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()->success()->title('Employee created.')->body('The Employee created successfully.');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {

        if (isset($data['name'], $data['email'], $data['password'])) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => bcrypt($data['password']),
                'is_admin' => true,
            ]);
            $data['user_id'] = $user->id;
        }
        unset($data['name'], $data['email'], $data['password']);
        return $data;
    }

    protected function afterCreate(): void
    {
        if (isset($this->form->getState()['roles'])) {
            $this->record->user->syncRoles($this->form->getState()['roles']);
        }
        try {
            $this->record->user->notify(new OnEmployeeRegistration($this->form->getState()['password']));
        } catch (\Exception $e) {
            Log::error('Error sending notification: ' . $e->getMessage());
            Notification::make()->danger()->title('Notification Error')->body('Failed to send notification.')->send();
        }
        $this->form->fill([]);
    }
}
