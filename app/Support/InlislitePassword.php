<?php

namespace App\Support;

/**
 * Kompatibilitas password dengan INLISLite (CodeIgniter 4 Shield).
 *
 * INLISLite memakai skema lama Shield (<= 1.0.0-beta.3, masih didukung lewat
 * `$supportOldDangerousPassword = true`):
 *
 *     password_hash(base64_encode(hash('sha384', $password, true)), PASSWORD_BCRYPT, ['cost' => 10])
 *
 * Artinya hash di kolom `users.password_hash` BUKAN bcrypt dari password
 * mentah, melainkan bcrypt dari SHA-384 password yang di-base64. Verifikasi
 * memakai password_verify() dengan nilai yang sudah di-prehash itulah.
 *
 * Helper ini menerima dua skema agar transisi aman:
 *  1. Shield versi baru / hash bcrypt biasa -> password mentah.
 *  2. Shield versi lama (INLISLite)         -> base64(sha384(password)).
 *
 * Saat menulis password baru kami sengaja memakai skema lama supaya password
 * yang diubah di dapurarsip tetap bisa dipakai di INLISLite.
 */
final class InlislitePassword
{
    /** Cost yang dipakai INLISLite (Config\Auth::$hashCost = 10). */
    public const COST = 10;

    /**
     * Buat hash password yang bisa dibaca INLISLite maupun dapurarsip.
     */
    public static function make(string $password): string
    {
        return password_hash(self::preHash($password), PASSWORD_BCRYPT, ['cost' => self::COST]);
    }

    /**
     * Cek password terhadap hash tersimpan, mendukung kedua skema.
     */
    public static function check(string $password, ?string $hash): bool
    {
        if (! is_string($hash) || $hash === '') {
            return false;
        }

        // Shield versi baru / hash bcrypt standar.
        if (password_verify($password, $hash)) {
            return true;
        }

        // Shield versi lama yang dipakai INLISLite.
        return password_verify(self::preHash($password), $hash);
    }

    /**
     * Apakah hash tersimpan sudah memakai skema INLISLite untuk password ini.
     */
    public static function isInlisliteHash(string $password, ?string $hash): bool
    {
        return is_string($hash) && $hash !== ''
            && password_verify(self::preHash($password), $hash);
    }

    /**
     * Nilai yang sebenarnya di-bcrypt oleh Shield versi lama.
     */
    public static function preHash(string $password): string
    {
        return base64_encode(hash('sha384', $password, true));
    }
}
