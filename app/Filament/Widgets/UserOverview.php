<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $users = User::query();
        $employee = Employee::query();
        $department = Department::query();
        $contact = Contact::query();
        return [
            Stat::make('Total Users', $users->count()),
            Stat::make('Active Users', $users->where('status', 'active')->count()),
            Stat::make('In Active Users', $users->where('status', 'inactive')->count()),
            Stat::make('Employee', $employee->count()),
            Stat::make('departments', $department->count()),
            Stat::make('Total Contacts', $contact->count()),
        ];
    }
}
