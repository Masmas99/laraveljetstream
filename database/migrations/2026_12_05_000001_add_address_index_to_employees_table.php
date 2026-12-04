<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasIndex('employees', 'employees_address_index')) {
            return;
        }

        // MySQL/MariaDB tidak mengizinkan index penuh pada kolom TEXT/BLOB
        // tanpa panjang prefix. Gunakan prefix 191 karakter (aman untuk
        // utf8mb4 pada InnoDB lama). Driver lain memakai index biasa.
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('CREATE INDEX employees_address_index ON employees (address(191))');

            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            $table->index('address', 'employees_address_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex('employees_address_index');
        });
    }
};
