<?php

namespace App\Livewire\Settings;

use App\Enums\SettingDefaultsEnum;
use App\Models\SeoManagement;
use App\Models\Setting;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms;
use Filament\Notifications\Notification;
use Livewire\Attributes\On; 
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Filament\Forms\Components\View;


class SEOSetting extends Component  implements HasForms
{
    public $image, $title, $description, $keywords, $social_title, $social_description;
    private $settingGroup = SettingDefaultsEnum::DEFAULT_SEO->value;
    private $setting_key = SeoManagement::class;
    private $setting_value = 'SeoManagement::class';
    use InteractsWithForms;

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Section::make('SEO Settings')
                ->description('Configure your SEO settings here. This will help improve your site\'s visibility on search engines.')
                ->collapsed(true)                
                ->schema([
                    Forms\Components\Grid::make(12)
                    ->schema([
                        Forms\Components\Section::make()
                        ->schema([
                            Forms\Components\FileUpload::make('image')
                            ->label('SEO Image')
                            ->previewable()
                            ->directory('seo')
                            ->imageEditor()
                            ->image()
                            ->openable()
                            ->extraAttributes(['autocomplete' => 'off'])
                            ->imagePreviewHeight(340),
                        ])
                        ->columnSpan(3),
                        Forms\Components\Section::make()
                        ->columns(2)
                        ->schema([
                            Forms\Components\TagsInput::make('keywords')
                            ->label('SEO Keywords')
                            ->nestedRecursiveRules([
                                'min:3',
                                'max:255',
                            ])
                            ->splitKeys(['Tab', ','])
                            ->validationAttribute('SEO Keywords')
                            ->placeholder('Enter your SEO keywords')
                            ->required()
                            ->columnSpan(2)
                            ->extraAttributes(['autocomplete' => 'off']),
                            Forms\Components\TextInput::make('title')
                            ->label('SEO Title')
                            ->maxLength(255)
                            ->validationAttribute('SEO Title')
                            ->placeholder('Enter your SEO title')
                            ->required()
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\TextInput::make('social_title')
                            ->label('Social Title')
                            ->maxLength(255)
                            ->placeholder('Enter your social title')
                            ->required()
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\Textarea::make('description')
                            ->label('SEO Description')
                            ->validationAttribute('SEO Description')
                            ->placeholder('Enter your SEO description')
                            ->required()                    
                            ->maxLength(255)
                            ->extraAttributes(['autocomplete' => 'off']),
                        Forms\Components\Textarea::make('social_description')
                            ->label('Social Description')
                            ->placeholder('Enter your social description')
                            ->required()
                            ->maxLength(255)
                            ->extraAttributes(['autocomplete' => 'off']),                        
                        View::make('components.update-button')->columnSpan(2),
                        ])
                        ->columnSpan(9),
                    ]),
                    
                ]),
        ];
    }

    

    public function mount(): void
    {
        $settings = Setting::where('group', $this->settingGroup)->first();
        if ($settings && isset($settings->seo)) {
            $seoSettings =  $settings->seo->toArray();
        } else {
            $seoSettings = [
                'title'              => '',
                'description'        => '',
                'keywords'           => [],
                'image'              => '',
                'social_title'       => '',
                'social_description' => '',
            ];
        }

        $this->form->fill($seoSettings);
    }

    #[On('create-seo-settings')]
    public function save(): void
    {
        $data = $this->form->getState();
        try {
           
           $setting = Setting::updateOrCreate([
                'key' => $this->settingGroup,
                'group' => $this->settingGroup,
            ], [
                'value' => $this->setting_value,
            ]);

            $setting->seo()->updateOrCreate(
                ['seoable_id' => $setting->id, 'seoable_type' => Setting::class],
                [
                    'title' => $data['title'],
                    'user_id' => auth()->id(),
                    'description' => $data['description'],
                    'keywords' => $data['keywords'],
                    'image' => $data['image'],
                    'social_title' => $data['social_title'],
                    'social_description' => $data['social_description'],
                ]
                );

            $setting->value = $setting->seo->id;
            $setting->save();
            
       
            Notification::make()
                ->title('SEO Section saved')
                ->success()
                ->body('SEO details have been saved successfully.')
                ->send();
        } catch (\Throwable $th) {
            Notification::make()
                ->title('Error saving SEO details')
                ->body('There was an error saving the SEO details. Please try again.' . config('app.debug') ? $th->getMessage() : '')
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
