<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupGuesses extends Model
{
    protected $primaryKey = 'ID';

    protected $table = 'groupguesses';

    public $timestamps = false;

    protected $fillable = [
        'NamaKetua',
        'NomerTelponKetua',
        'AsalInstansi',
        'AlamatInstansi',
        'TeleponInstansi',
        'EmailInstansi',
        'CountPersonel',
        'CountPNS',
        'CountPSwasta',
        'CountPeneliti',
        'CountGuru',
        'CountDosen',
        'CountPensiunan',
        'CountTNI',
        'CountWiraswasta',
        'CountPelajar',
        'CountMahasiswa',
        'CountLainnya',
        'CountSD',
        'CountSMP',
        'CountSMA',
        'CountD1',
        'CountD2',
        'CountD3',
        'CountS1',
        'CountS2',
        'CountS3',
        'CountLaki',
        'CountPerempuan',
        'TujuanKunjungan_ID',
        'LocationLoans_ID',
        'Location_ID',
        'Information',
        'NoPengunjung',
        'CreateBy',
        'CreateDate',
        'CreateTerminal',
        'UpdateBy',
        'UpdateDate',
        'UpdateTerminal',
    ];

    protected function casts(): array
    {
        return [
            'CreateDate' => 'datetime',
            'UpdateDate' => 'datetime',
            'CountPersonel' => 'integer',
            'CountPNS' => 'integer',
            'CountPSwasta' => 'integer',
            'CountPeneliti' => 'integer',
            'CountGuru' => 'integer',
            'CountDosen' => 'integer',
            'CountPensiunan' => 'integer',
            'CountTNI' => 'integer',
            'CountWiraswasta' => 'integer',
            'CountPelajar' => 'integer',
            'CountMahasiswa' => 'integer',
            'CountLainnya' => 'integer',
            'CountSD' => 'integer',
            'CountSMP' => 'integer',
            'CountSMA' => 'integer',
            'CountD1' => 'integer',
            'CountD2' => 'integer',
            'CountD3' => 'integer',
            'CountS1' => 'integer',
            'CountS2' => 'integer',
            'CountS3' => 'integer',
            'CountLaki' => 'integer',
            'CountPerempuan' => 'integer',
        ];
    }

    public static function getDailySummary()
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $total = self::whereDate('CreateDate', $today)->sum('CountPersonel');
        $total_yesterday = self::whereDate('CreateDate', $yesterday)->sum('CountPersonel');

        $increase_count = $total - $total_yesterday;
        $increase_percentage = $total_yesterday > 0
            ? round(($increase_count / $total_yesterday) * 100, 1)
            : 0;

        return (object) [
            'total' => $total,
            'total_last_period' => $total_yesterday,
            'increase_count' => $increase_count,
            'increase_percentage' => $increase_percentage,
        ];
    }

    public static function getMonthlySummary()
    {
        $total = self::whereYear('CreateDate', now()->year)
            ->whereMonth('CreateDate', now()->month)
            ->sum('CountPersonel');

        $total_last_month = self::whereYear('CreateDate', now()->subMonth()->year)
            ->whereMonth('CreateDate', now()->subMonth()->month)
            ->sum('CountPersonel');

        $increase_count = $total - $total_last_month;
        $increase_percentage = $total_last_month > 0
            ? round(($increase_count / $total_last_month) * 100, 1)
            : 0;

        return (object) [
            'total' => $total,
            'total_last_period' => $total_last_month,
            'increase_count' => $increase_count,
            'increase_percentage' => $increase_percentage,
        ];
    }

    public static function getYearlySummary()
    {
        $total = self::whereYear('CreateDate', now()->year)->sum('CountPersonel');
        $total_last_year = self::whereYear('CreateDate', now()->subYear()->year)->sum('CountPersonel');

        $increase_count = $total - $total_last_year;
        $increase_percentage = $total_last_year > 0
            ? round(($increase_count / $total_last_year) * 100, 1)
            : 0;

        return (object) [
            'total' => $total,
            'total_last_period' => $total_last_year,
            'increase_count' => $increase_count,
            'increase_percentage' => $increase_percentage,
        ];
    }
}
