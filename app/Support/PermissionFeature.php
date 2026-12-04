<?php

namespace App\Support;

use Illuminate\Support\Str;

class PermissionFeature
{
    /**
     * Urutan fitur pada halaman permission dan form role.
     */
    public const ORDER = [
        'dashboard',
        'chat',
        'employees',
        'users',
        'roles',
        'permissions',
    ];

    /**
     * Label fitur yang ditampilkan ke pengguna.
     */
    public const LABELS = [
        'dashboard' => 'Dashboard',
        'chat' => 'Chat',
        'employees' => 'Karyawan',
        'users' => 'Pengguna',
        'roles' => 'Roles',
        'permissions' => 'Permissions',
    ];

    /**
     * Deskripsi singkat setiap fitur.
     */
    public const DESCRIPTIONS = [
        'dashboard' => 'Akses ke ringkasan dan halaman utama aplikasi.',
        'chat' => 'Percakapan langsung antar pengguna panel admin.',
        'employees' => 'Kelola data karyawan, NIK, dan alamat.',
        'users' => 'Kelola akun pengguna dan role yang diberikan.',
        'roles' => 'Atur kumpulan permission untuk setiap role.',
        'permissions' => 'Kelola daftar aksi yang tersedia di aplikasi.',
    ];

    /**
     * Urutan aksi di dalam sebuah fitur.
     */
    public const ACTION_ORDER = [
        'view',
        'send',
        'create',
        'update',
        'delete',
        'manage',
        'export',
        'import',
    ];

    /**
     * Label aksi yang ditampilkan ke pengguna.
     */
    public const ACTION_LABELS = [
        'view' => 'Lihat',
        'send' => 'Kirim',
        'create' => 'Tambah',
        'update' => 'Ubah',
        'delete' => 'Hapus',
        'manage' => 'Kelola',
        'export' => 'Ekspor',
        'import' => 'Impor',
    ];

    public static function label(string $feature): string
    {
        return self::LABELS[$feature] ?? Str::headline($feature);
    }

    public static function description(string $feature): string
    {
        return self::DESCRIPTIONS[$feature] ?? 'Akses untuk fitur '.self::label($feature).'.';
    }

    public static function actionLabel(string $action): string
    {
        return self::ACTION_LABELS[$action] ?? Str::headline($action);
    }

    public static function sortIndex(string $feature): int
    {
        $index = array_search($feature, self::ORDER, true);

        return $index === false ? 999 : $index;
    }

    public static function actionSortIndex(string $action): int
    {
        $index = array_search($action, self::ACTION_ORDER, true);

        return $index === false ? 999 : $index;
    }

    public static function compare(string $first, string $second): int
    {
        $order = self::sortIndex($first) <=> self::sortIndex($second);

        return $order !== 0 ? $order : strcmp($first, $second);
    }

    public static function permissionSortKey(string $permission): string
    {
        [$feature, $action] = array_pad(explode('.', $permission, 2), 2, '');

        return sprintf(
            '%04d-%04d-%s',
            self::sortIndex($feature),
            self::actionSortIndex($action),
            $permission,
        );
    }
}
