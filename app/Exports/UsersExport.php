<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return User::select('email', 'name', 'role')->get()->map(function ($user) {
            $user->role = $user->role === 'admin' ? 'Admin' : 'Staff';
            return $user;
        });
    }    

    public function headings(): array
    {
        return ['Email', 'Name', 'Role'];
    }
}
