<?php

use GeoSot\EnvEditor\Facades\EnvEditor;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

// randomString
if (!function_exists('randomString')) {
    function randomString($strLength = 6, $prefix = '', $toUppercase = true, $onlyNumber = false): string
    {
        $charString = "abcdefghjklmnopqrstuvwxyzABCDEFGHJKLMNOPQRSTUVWXYZ1234567890";
        $charString = $onlyNumber ? "123456789012345678901234567890" : $charString;

        $random = str_shuffle($charString);
        $random = $prefix . ($toUppercase ? strtoupper($random) : $random);

        return substr($random, 0, $strLength);
    }
}

// updateEnv
if (!function_exists('updateEnv')) {
    function updateEnv(array $data, $settingGroup = null): void
    {
        $settingGroup = $settingGroup ? ['group' => $settingGroup] : [];
        try {
            foreach ($data as $key => $value) {
                if (filter_var($value, FILTER_VALIDATE_URL)) {
                    $value = rtrim($value, '/');
                }
                $value = '"' . $value . '"';
                if (EnvEditor::keyExists($key)) {
                    EnvEditor::editKey($key, $value);
                } else {
                    EnvEditor::addKey($key, $value, $settingGroup);
                }
            }
        } catch (\Exception $e) {
            $errorMessage = config('app.debug') ? $e->getMessage() : '';
            Notification::make()
                ->title('Error updating .env file')
                ->body("There was an error updating the .env file. Please try again. $errorMessage")
                ->danger()
                ->send();
        }
    }
}

// isAdmin
if (!function_exists('isAdmin')) {
    function isAdmin(): bool
    {
        return auth()->check() ? auth()->user()->hasRole('super_admin') : false;
    }
}

// getCountryName
if (!function_exists('getCountryName')) {
    function getCountryName($countryId)
    {
        $country = DB::table('countries')->where('id', $countryId)->first();
        return $country ? $country->name : null;
    }
}
// getStateName
if (!function_exists('getStateName')) {
    function getStateName($stateId)
    {
        $state = DB::table('states')->where('id', $stateId)->first();
        return $state ? $state->name : null;
    }
}

// getCityName
if (!function_exists('getCityName')) {
    function getCityName($cityId)
    {
        $city = DB::table('cities')->where('id', $cityId)->first();
        return $city ? $city->name : null;
    }
}

// returnVackWithMsg
if (!function_exists('returnRedirect')) {
    function returnRedirect($type, $message, $route = false)
    {
        if ($route) {
            return Redirect::route($route)->with([
                'toast' => [
                    'type' => $type,
                    'message' => $message,
                ]
            ]);
        } else {
            return redirect()->back()->with([
                'toast' => [
                    'type' => $type,
                    'message' => $message,
                ]
            ]);
        }
    }
}
