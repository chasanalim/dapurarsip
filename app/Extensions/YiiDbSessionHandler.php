<?php

namespace App\Extensions;

use SessionHandlerInterface;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class YiiDbSessionHandler implements SessionHandlerInterface
{
    protected $table = 'session';
    protected $lifetime;

    public function __construct($lifetime = 120)
    {
        $this->lifetime = $lifetime;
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
        $session = DB::table($this->table)
            ->where('id', $sessionId)
            ->where('expire', '>', time())
            ->first();

        if ($session) {
            return $session->data;
        }

        return '';
    }

    public function write($sessionId, $data)
    {
        $expire = time() + $this->lifetime * 60;

        return DB::table($this->table)
            ->updateOrInsert(
                ['id' => $sessionId],
                [
                    'expire' => $expire,
                    'data'   => $data
                ]
            );
    }

    public function destroy($sessionId)
    {
        return DB::table($this->table)->where('id', $sessionId)->delete();
    }

    public function gc($lifetime)
    {
        return DB::table($this->table)->where('expire', '<', time())->delete();
    }
}
