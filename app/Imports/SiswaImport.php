<?php

namespace App\Imports;

use App\Models\Classroom;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SiswaImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public int $imported = 0;
    public int $skipped  = 0;

    private ?Role $siswaRole;

    public function __construct()
    {
        $this->siswaRole = Role::where('name', User::STUDENT)->first();
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $email = trim($row['email'] ?? '');
            $name  = trim($row['nama'] ?? $row['name'] ?? '');
            $nis   = trim($row['nis'] ?? '');

            if (empty($email) && empty($nis) && empty($name)) {
                $this->skipped++;
                continue;
            }

            // Generate email dari NIS jika tidak ada
            if (empty($email) && $nis) {
                $email = strtolower(str_replace(' ', '', $name)) . '@smamita.sch.id';
                // pastikan unik
                $suffix = 1;
                $base = $email;
                while (User::where('email', $email)->exists()) {
                    $email = str_replace('@', $suffix . '@', $base);
                    $suffix++;
                }
            }

            $password = !empty($row['password']) ? trim($row['password']) : ($nis ?: 'password123');

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name'      => $name ?: 'Tanpa Nama',
                    'nis_nip'   => $nis ?: null,
                    'phone'     => trim($row['no_hp'] ?? $row['phone'] ?? '') ?: null,
                    'gender'    => $this->parseGender($row['jenis_kelamin'] ?? $row['gender'] ?? ''),
                    'password'  => Hash::make($password),
                    'is_active' => true,
                ]
            );

            // Assign role siswa
            if ($this->siswaRole) {
                $user->roles()->syncWithoutDetaching([$this->siswaRole->id]);
            }

            // Assign ke kelas jika ada
            $namaKelas = trim($row['kelas'] ?? '');
            if ($namaKelas) {
                $classroom = Classroom::whereRaw('LOWER(name) = ?', [strtolower($namaKelas)])
                    ->orWhereRaw('LOWER(code) = ?', [strtolower($namaKelas)])
                    ->first();

                if ($classroom) {
                    $classroom->students()->syncWithoutDetaching([$user->id]);
                }
            }

            $this->imported++;
        }
    }

    private function parseGender(string $value): ?string
    {
        $v = strtoupper(trim($value));
        if (in_array($v, ['L', 'LAKI', 'LAKI-LAKI', 'M', 'MALE'])) return 'L';
        if (in_array($v, ['P', 'PEREMPUAN', 'WANITA', 'F', 'FEMALE'])) return 'P';
        return null;
    }
}
