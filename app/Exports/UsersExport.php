<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading
{
    public function query()
    {
        return User::with('roles');
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function headings(): array
    {
        return ['ID', 'Nama', 'Email', 'No. HP', 'Role', 'Status', 'Dibuat'];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->phone,
            $user->roles->pluck('display_name')->implode(', '),
            $user->is_active ? 'Aktif' : 'Nonaktif',
            $user->created_at?->format('Y-m-d'),
        ];
    }
}
