<?php

namespace App\Extensions;

use Illuminate\Contracts\Session\Session;
use SessionHandlerInterface;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class YiiDbSessionHandler implements SessionHandlerInterface
{
    protected $table = 'session';
    protected $lifetime;

    public function __construct($lifetime = 120)
    {
        $this->lifetime = $lifetime * 60;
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
        $record = DB::table($this->table)
            ->where('id', $sessionId)
            ->where('expire', '>', time())
            ->first();

        return $record ? base64_decode($record->data) : '';
    }

    public function write($sessionId, $data)
    {
        $expire = time() + $this->lifetime;

        DB::table($this->table)->updateOrInsert(
            ['id' => $sessionId],
            ['expire' => $expire, 'data' => base64_encode($data)]
        );

        return true;
    }

    public function destroy($sessionId)
    {
        DB::table($this->table)->where('id', $sessionId)->delete();
        return true;
    }

    public function gc($maxlifetime)
    {
        DB::table($this->table)->where('expire', '<', time())->delete();
        return true;
    }
}
