<?php

namespace App\Console\Commands;

use App\Models\Employee;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SeedEmployees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'employees:seed
                            {count=1000000 : Jumlah data karyawan yang dibuat}
                            {--fresh : Hapus data karyawan yang sudah ada terlebih dahulu}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat data contoh karyawan dalam jumlah besar';

    /**
     * Jumlah baris per satu query insert.
     */
    protected const BATCH_SIZE = 1000;

    /**
     * Jumlah kombinasi tanggal lahir pada NIK.
     */
    protected const DATE_COUNT = 35;

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = filter_var($this->argument('count'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        if ($count === false) {
            $this->components->error('Jumlah data harus berupa angka lebih dari 0.');

            return self::FAILURE;
        }

        if ($count > self::DATE_COUNT * 999_999) {
            $this->components->error('Jumlah data terlalu besar untuk format NIK yang digunakan.');

            return self::FAILURE;
        }

        $existing = Employee::query()->count();

        if ($existing > 0 && ! $this->option('fresh')) {
            $this->components->error(
                'Tabel karyawan sudah berisi '.number_format($existing, 0, ',', '.').' data. Gunakan --fresh untuk membuat ulang.'
            );

            return self::FAILURE;
        }

        if ($this->option('fresh')) {
            $this->components->info('Menghapus data karyawan lama...');
            DB::table('employees')->truncate();
        }

        $this->components->info('Membuat '.number_format($count, 0, ',', '.').' data karyawan...');

        $firstNames = [
            'Adi', 'Agus', 'Ahmad', 'Aisyah', 'Andi', 'Anisa', 'Arif', 'Ayu', 'Bagus', 'Bayu',
            'Budi', 'Citra', 'Dewi', 'Dian', 'Dimas', 'Dwi', 'Eka', 'Fajar', 'Farhan', 'Fitri',
            'Galih', 'Hana', 'Hendra', 'Indah', 'Intan', 'Irfan', 'Joko', 'Kartika', 'Lestari', 'Lukman',
            'Maya', 'Mega', 'Muhammad', 'Nadia', 'Nanda', 'Nia', 'Nur', 'Putri', 'Rahmat', 'Rani',
            'Raka', 'Rina', 'Rizky', 'Sari', 'Siti', 'Taufik', 'Tika', 'Wahyu', 'Yoga', 'Yuni',
        ];

        $lastNames = [
            'Pratama', 'Saputra', 'Wijaya', 'Hidayat', 'Nugroho', 'Santoso', 'Kusuma', 'Setiawan', 'Firmansyah', 'Ramadhan',
            'Lestari', 'Anggraini', 'Permata', 'Safitri', 'Wulandari', 'Maulana', 'Fauzi', 'Hakim', 'Siregar', 'Simanjuntak',
            'Nasution', 'Sitorus', 'Ginting', 'Sitompul', 'Pangestu', 'Utomo', 'Purnomo', 'Susanto', 'Handoko', 'Wibowo',
        ];

        $streets = [
            'Merdeka', 'Diponegoro', 'Sudirman', 'Thamrin', 'Gatot Subroto', 'Ahmad Yani', 'Pahlawan', 'Melati',
            'Mawar', 'Anggrek', 'Kenanga', 'Cempaka', 'Kartini', 'Cendrawasih', 'Rajawali', 'Elang',
            'Pemuda', 'Pelajar', 'Veteran', 'Kebangsaan',
        ];

        $villages = [
            'Sukamaju', 'Sukasari', 'Cempaka Putih', 'Mekarsari', 'Karang Anyar', 'Tanjung Sari', 'Sumber Rejo',
            'Margahayu', 'Cibiru', 'Rawa Buaya', 'Kebon Jeruk', 'Cipedak', 'Penggilingan', 'Bintaro', 'Pondok Kopi',
        ];

        $districts = [
            'Cilandak', 'Kebayoran Baru', 'Pancoran', 'Tebet', 'Menteng', 'Senen', 'Kemayoran', 'Cengkareng',
            'Kalideres', 'Penjaringan', 'Coblong', 'Sukajadi', 'Tampan', 'Medan Kota', 'Gubeng',
        ];

        $cities = [
            'Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Barat', 'Jakarta Utara', 'Bandung', 'Surabaya',
            'Yogyakarta', 'Semarang', 'Medan', 'Pekanbaru',
        ];

        $dates = [];

        for ($index = 0; $index < self::DATE_COUNT; $index++) {
            $dates[] = sprintf(
                '%02d%02d%02d',
                ($index % 28) + 1,
                ($index % 12) + 1,
                70 + intdiv($index, 12),
            );
        }

        $firstCount = count($firstNames);
        $lastCount = count($lastNames);
        $streetCount = count($streets);
        $villageCount = count($villages);
        $districtCount = count($districts);
        $cityCount = count($cities);
        $now = now();

        $bar = $this->output->createProgressBar($count);
        $bar->setRedrawFrequency(max(1, intdiv($count, 100)));
        $bar->start();

        DB::connection()->disableQueryLog();

        DB::transaction(function () use (
            $count,
            $firstNames,
            $lastNames,
            $streets,
            $villages,
            $districts,
            $cities,
            $dates,
            $firstCount,
            $lastCount,
            $streetCount,
            $villageCount,
            $districtCount,
            $cityCount,
            $now,
            $bar,
        ): void {
            for ($offset = 0; $offset < $count; $offset += self::BATCH_SIZE) {
                $limit = min(self::BATCH_SIZE, $count - $offset);
                $rows = [];

                for ($index = $offset; $index < $offset + $limit; $index++) {
                    $rows[] = [
                        'name' => $firstNames[$index % $firstCount].' '.$lastNames[intdiv($index, $firstCount) % $lastCount],
                        'nik' => '3171'
                            .$dates[$index % self::DATE_COUNT]
                            .str_pad((string) intdiv($index, self::DATE_COUNT), 6, '0', STR_PAD_LEFT),
                        'address' => 'Jl. '.$streets[$index % $streetCount]
                            .' No. '.(($index % 200) + 1)
                            .', RT '.str_pad((string) (($index % 12) + 1), 2, '0', STR_PAD_LEFT)
                            .'/RW '.str_pad((string) (($index % 8) + 1), 2, '0', STR_PAD_LEFT)
                            .', '.$villages[intdiv($index, 3) % $villageCount]
                            .', '.$districts[intdiv($index, 7) % $districtCount]
                            .', '.$cities[intdiv($index, 11) % $cityCount],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                DB::table('employees')->insert($rows);
                $bar->advance($limit);
            }
        });

        $bar->finish();
        $this->newLine(2);

        Cache::forget('employees.total');

        $this->components->info(
            'Selesai. '.number_format($count, 0, ',', '.').' data karyawan berhasil dibuat.'
        );

        return self::SUCCESS;
    }
}
