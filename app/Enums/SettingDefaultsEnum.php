<?php
namespace App\Enums;

enum SettingDefaultsEnum: string
{
     case DEFAULT_SEO = 'DEFAULT_SEO';
     case DEFAULT_ANNOUNCEMENT = 'DEFAULT_ANNOUNCEMENT';
     case DEFAULT_SUBSCRIBER = 'DEFAULT_SUBSCRIBER';

     public static function getValues(): array
     {
         return array_column(self::cases(), 'value');
     }
     
}