<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberGuesses extends Model
{
    protected $primaryKey = 'ID';

    protected $table = 'memberguesses';

    public $timestamps = false;

    protected $fillable = [
        'NoAnggota',
        'Nama',
        'Status_id',
        'MasaBerlaku_id',
        'Location_Id',
        'TujuanKunjungan_Id',
        'JenisKelamin_id',
        'Profesi_id',
        'PendidikanTerakhir_id',
        'LOCATIONLOANS_ID',
        'Alamat',
        'Information',
        'NoPengunjung',
        'CreateBy',
        'CreateDate',
        'CreateTerminal',
        'UpdateBy',
        'UpdateDate',
        'UpdateTerminal',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'Location_Id', 'ID');
    }

    public function locationLibrary(): BelongsTo
    {
        return $this->belongsTo(LocationLibrary::class, 'LOCATIONLOANS_ID', 'ID');
    }

    public static function getDailySummary()
    {
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $total = self::whereDate('CreateDate', $today)->count();
        $total_yesterday = self::whereDate('CreateDate', $yesterday)->count();

        $increase_count = $total - $total_yesterday;
        $increase_percentage = $total_yesterday > 0
            ? round(($increase_count / $total_yesterday) * 100, 1)
            : 0;

        // $increase_percentage = round(($increase_count / $total_yesterday) * 100, 1);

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
            ->count();

        $total_last_month = self::whereYear('CreateDate', now()->subMonth()->year)
            ->whereMonth('CreateDate', now()->subMonth()->month)
            ->count();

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
        $total = self::whereYear('CreateDate', now()->year)->count();
        $total_last_year = self::whereYear('CreateDate', now()->subYear()->year)->count();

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
