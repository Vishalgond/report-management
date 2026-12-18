<?php

namespace App\Livewire\Settings;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms;
use Filament\Notifications\Notification;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Filament\Forms\Components\View;

class SiteSetting extends Component implements HasForms
{
    use InteractsWithForms;

    public $REACT_APP_URL, $APP_NAME, $APP_LOGO, $APP_FAVICON;
    private $settingGroup = 'REACT_APP';

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Section::make('Site Settings')
                ->description('Configure your site settings here.')
                ->collapsed(false)
                ->columns(2)
                ->schema([     
                    Forms\Components\TextInput::make('APP_NAME')
                        ->label('Application Name')
                        ->placeholder('Enter the application name')
                        ->required()
                        ->extraAttributes(['autocomplete' => 'off']),
                    Forms\Components\TextInput::make('REACT_APP_URL')
                        ->label('Application URL')
                        ->placeholder('Enter the application URL')
                        ->required()
                        ->extraAttributes(['autocomplete' => 'off']),
                    // company logo and favicon
                    Forms\Components\FileUpload::make('APP_LOGO')
                        ->label('Application Logo')
                        ->image()
                        ->maxSize(1024)
                        ->imageEditor()
                        ->openable()
                        ->placeholder('Enter the application logo URL')
                        ->previewable()
                        ->imagePreviewHeight(150)
                        ->extraAttributes(['autocomplete' => 'off']),
                    Forms\Components\FileUpload::make('APP_FAVICON')
                        ->label('Application Favicon')
                        ->placeholder('Enter the application favicon URL')
                        ->previewable()
                        ->imageEditor()
                        ->openable()
                        ->extraAttributes(['autocomplete' => 'off'])
                        ->imagePreviewHeight(150),
                    

                
                    View::make('components.update-button')->columnSpan(2),

                ]),
        ];
    }


    public function mount(): void
    {
        $settings = DB::table('settings')
            ->where('group', $this->settingGroup)
            ->pluck('value', 'key')
            ->toArray();

        $this->form->fill($settings);
    }

    public function save(): void
    {
        $data = $this->form->getState();
     
        $data['REACT_APP_NAME'] = $data['APP_NAME'];
        $data['REACT_APP_LOGO'] = $data['APP_LOGO'];
        $data['REACT_APP_FAVICON'] = $data['APP_FAVICON'];
       
        try {
            foreach ($data as $key => $value) {
              
                DB::table('settings')->updateOrInsert(
                    ['key' => $key,],
                    [
                        'value' => $value,
                        'group' => $this->settingGroup
                    ],

                ); 
                unset($data['REACT_APP_NAME'], $data['REACT_APP_LOGO'], $data['REACT_APP_FAVICON']);
                updateEnv($data);
            }
            Notification::make()
                ->title('Site Section saved')
                ->success()
                ->body('Site settings have been saved successfully.')
                ->send();
        } catch (\Throwable $th) {
            Notification::make()
                ->title('Error saving Site settings')
                ->body('There was an error saving the Site settings. Please try again.' . config('app.debug') ? $th->getMessage() : '')
                ->danger()
                ->send();
        }
    }



    public function render()
    {
        return <<<'HTML'
            <form wire:submit.prevent="save" class="space-y-6">
             {{ $this->form }}    
            </form>   
        HTML;
    }
}
