<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow
{
    /**
     * Format kolom Excel: nama | email | phone | role
     */
    public function model(array $row)
    {
        if (empty($row['email'])) return null;

        $user = User::updateOrCreate(
            ['email' => $row['email']],
            [
                'name' => $row['nama'] ?? $row['name'] ?? 'Tanpa Nama',
                'phone' => $row['phone'] ?? null,
                'password' => Hash::make($row['password'] ?? 'password'),
                'is_active' => true,
            ]
        );

        if (! empty($row['role'])) {
            $user->assignRole($row['role']);
        }

        return $user;
    }
}
