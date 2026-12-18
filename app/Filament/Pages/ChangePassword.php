<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password; 
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ChangePassword extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    public ?string $new_password = null;
    public ?string $new_password_confirmation = null;

    protected static string $layout = 'filament-panels::components.layout.simple';
    protected static string $view = 'filament.pages.change-password';
    protected static bool   $shouldRegisterNavigation = false; 
    protected static ?string $title = 'Change Password';
    protected ?string $subheading = 'For security reasons, please change your password.';
    protected function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('new_password')
                ->label('New Password')
                ->password()
                ->required()
                ->maxLength(255)
                ->revealable()
                ->minLength(8)
                ->rules([Password::defaults()]), 
            Forms\Components\TextInput::make('new_password_confirmation')
                ->label('Confirm Password')
                ->password()
                ->maxLength(255)
                ->revealable()
                ->required()
                ->same('new_password'),
        ];
    }

    public function submit(): void
    {
        $data = $this->form->getState();
        $user = User::findOrFail(Auth::id()); 
        $user->password = Hash::make($data['new_password']);
        $user->must_change_password = 0;
        $user->save();
        $this->redirect(route('filament.admin.pages.dashboard'));
    }

    public static function hasLogo(): bool
    {
        return asset('/logo.jpg') !== null;
    }

  
}