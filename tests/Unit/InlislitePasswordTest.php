<?php

use App\Support\InlislitePassword;

it('membuat hash yang bisa diverifikasi dengan skema INLISLite', function () {
    $hash = InlislitePassword::make('rahasia123');

    // Skema lama Shield: bcrypt(base64(sha384(password))).
    expect(password_verify(InlislitePassword::preHash('rahasia123'), $hash))->toBeTrue()
        ->and(InlislitePassword::check('rahasia123', $hash))->toBeTrue()
        ->and(InlislitePassword::isInlisliteHash('rahasia123', $hash))->toBeTrue();
});

it('membaca hash lama INLISLite yang tidak cocok jika diverifikasi langsung', function () {
    // Contoh hash asli dari DB INLISLite (dipakai 48 user, termasuk admin).
    $hash = '$2y$10$Okt/MoTmJrf9Eh04BQyHd.BFIQx919T3qYdNx5TrDpZ/JjGmxXVh.';

    expect(password_verify('P@ssw0rd', $hash))->toBeFalse()
        ->and(InlislitePassword::check('P@ssw0rd', $hash))->toBeTrue();
});

it('tetap menerima hash bcrypt standar (Shield versi baru)', function () {
    $hash = password_hash('rahasia123', PASSWORD_BCRYPT, ['cost' => 4]);

    expect(InlislitePassword::check('rahasia123', $hash))->toBeTrue();
});

it('menolak password salah dan hash kosong', function () {
    $hash = InlislitePassword::make('rahasia123');

    expect(InlislitePassword::check('salah', $hash))->toBeFalse()
        ->and(InlislitePassword::check('rahasia123', null))->toBeFalse()
        ->and(InlislitePassword::check('rahasia123', ''))->toBeFalse();
});
