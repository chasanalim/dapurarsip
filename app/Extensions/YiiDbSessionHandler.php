<?php

namespace App\Extensions;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use SessionHandlerInterface;

/**
 * Session handler untuk database bersama.
 *
 * Mendukung dua schema:
 * - Yii  : `session`    (id, expire, data)
 * - CI4  : `ci_sessions` (id, ip_address, timestamp, data)
 *
 * Schema dideteksi otomatis dari kolom yang ada, sehingga tabel bisa
 * ditentukan lewat SESSION_TABLE di .env tanpa mengubah kode.
 */
class YiiDbSessionHandler implements SessionHandlerInterface
{
    protected $table;

    protected $lifetime;

    protected $ci4Schema = null;

    public function __construct($lifetime = 120)
    {
        $this->lifetime = (int) $lifetime;
        $this->table = config('session.table', 'session') ?: 'session';
    }

    /**
     * Tabel CI4 memakai `timestamp` (last activity), bukan `expire`.
     */
    protected function isCi4Schema()
    {
        if ($this->ci4Schema === null) {
            $this->ci4Schema = ! Schema::hasColumn($this->table, 'expire')
                && Schema::hasColumn($this->table, 'timestamp');
        }

        return $this->ci4Schema;
    }

    protected function ttl()
    {
        return $this->lifetime * 60;
    }

    public function open($savePath, $sessionName)
    {
        return true;
    }

    public function close()
    {
        return true;
    }

    public function read($sessionId)
    {
        $query = DB::table($this->table)->where('id', $sessionId);

        if ($this->isCi4Schema()) {
            $query->where('timestamp', '>', time() - $this->ttl());
        } else {
            $query->where('expire', '>', time());
        }

        $session = $query->first();

        return $session ? $session->data : '';
    }

    public function write($sessionId, $data)
    {
        if ($this->isCi4Schema()) {
            return DB::table($this->table)->updateOrInsert(
                ['id' => $sessionId],
                [
                    'ip_address' => request()->ip(),
                    'timestamp' => time(),
                    'data' => $data,
                ]
            );
        }

        return DB::table($this->table)->updateOrInsert(
            ['id' => $sessionId],
            [
                'expire' => time() + $this->ttl(),
                'data' => $data,
            ]
        );
    }

    public function destroy($sessionId)
    {
        return (bool) DB::table($this->table)->where('id', $sessionId)->delete();
    }

    public function gc($lifetime)
    {
        if ($this->isCi4Schema()) {
            return DB::table($this->table)->where('timestamp', '<', time() - $this->ttl())->delete();
        }

        return DB::table($this->table)->where('expire', '<', time())->delete();
    }
}
