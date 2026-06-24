<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class SiswaTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new SiswaDataSheet(),
            new SiswaPetunjukSheet(),
        ];
    }
}

class SiswaDataSheet implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    public function title(): string { return 'Data Siswa'; }

    public function headings(): array
    {
        return ['NIS', 'Nama', 'Email', 'Password', 'No_HP', 'Jenis_Kelamin', 'Kelas'];
    }

    public function array(): array
    {
        return [
            // Baris contoh (warna berbeda via styles)
            ['2425001', 'Ahmad Fauzi', 'ahmad.fauzi@smamita.sch.id', '2425001', '08123456789', 'L', 'X-A'],
            ['2425002', 'Siti Nurhaliza', 'siti.nurhaliza@smamita.sch.id', '2425002', '08234567890', 'P', 'X-B'],
            ['2425003', 'Budi Santoso', 'budi.santoso@smamita.sch.id', '2425003', '', 'L', 'XI-A'],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 14,   // NIS
            'B' => 28,   // Nama
            'C' => 32,   // Email
            'D' => 14,   // Password
            'E' => 16,   // No HP
            'F' => 16,   // Jenis Kelamin
            'G' => 12,   // Kelas
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        // Header (row 1)
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1B3D8C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(22);

        // Baris contoh (rows 2-4)
        $sheet->getStyle('A2:G4')->applyFromArray([
            'font' => ['color' => ['rgb' => '6C757D'], 'italic' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8F9FA']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DEE2E6']]],
        ]);

        // Freeze header row
        $sheet->freezePane('A2');

        // Auto filter
        $sheet->setAutoFilter('A1:G1');

        return [];
    }
}

class SiswaPetunjukSheet implements FromArray, WithStyles, WithColumnWidths, WithTitle
{
    public function title(): string { return 'Petunjuk Pengisian'; }

    public function array(): array
    {
        return [
            ['PETUNJUK PENGISIAN DATA SISWA'],
            [''],
            ['Isi data pada sheet "Data Siswa". Hapus baris contoh sebelum upload.'],
            [''],
            ['KETERANGAN KOLOM:'],
            ['Kolom',    'Keterangan',                                   'Wajib?', 'Contoh'],
            ['NIS',      'Nomor Induk Siswa',                            'Tidak',  '2425001'],
            ['Nama',     'Nama lengkap siswa',                           'YA',     'Ahmad Fauzi'],
            ['Email',    'Email untuk login. Jika kosong, dibuat otomatis dari nama.', 'Tidak', 'ahmad@smamita.sch.id'],
            ['Password', 'Password awal. Jika kosong, NIS digunakan sebagai password.', 'Tidak', '2425001'],
            ['No_HP',    'Nomor HP siswa (opsional)',                    'Tidak',  '08123456789'],
            ['Jenis_Kelamin', 'Isi L (Laki-laki) atau P (Perempuan)',  'Tidak',  'L'],
            ['Kelas',    'Nama kelas sesuai data kelas di sistem',       'Tidak',  'X-A'],
            [''],
            ['CATATAN PENTING:'],
            ['- Baris contoh (warna abu-abu) harus dihapus sebelum upload.'],
            ['- Kolom NIS dan Nama minimal salah satu harus diisi.'],
            ['- Kolom Email harus unik; jika duplikat, data yang ada akan diperbarui.'],
            ['- Nama kelas harus sama persis dengan nama kelas yang ada di sistem.'],
            ['- Format file: .xlsx atau .xls'],
            [''],
            ['Versi template: 1.0 — SMAMITA ' . date('Y')],
        ];
    }

    public function columnWidths(): array
    {
        return ['A' => 18, 'B' => 55, 'C' => 12, 'D' => 25];
    }

    public function styles(Worksheet $sheet): array
    {
        // Judul
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '1B3D8C']],
        ]);
        // Sub-header "KETERANGAN KOLOM"
        $sheet->getStyle('A5')->applyFromArray([
            'font' => ['bold' => true, 'size' => 11],
        ]);
        // Header tabel keterangan
        $sheet->getStyle('A6:D6')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1B3D8C']],
        ]);
        // "CATATAN PENTING"
        $sheet->getStyle('A15')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'C0392B']],
        ]);
        // Data rows style
        $sheet->getStyle('A7:D13')->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DEE2E6']]],
        ]);
        // Wrap text on description column
        $sheet->getStyle('B1:B30')->getAlignment()->setWrapText(true);

        return [];
    }
}
