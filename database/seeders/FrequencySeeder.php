<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FrequencySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Insert ke tabel references
        $referenceId = DB::table('refferences')->insertGetId([
            'Name'            => 'Frequency',
            'Format_id'       => 1,
            'CreateBy'        => 1,
            'CreateDate'      => $now,
            'CreateTerminal'  => 'system',
            'UpdateBy'        => 1,
            'UpdateDate'      => $now,
            'UpdateTerminal'  => 'system',
        ]);

        // 2. Data Frequency Items
        $items = [
            ['code' => 'MONTHLY',    'name' => 'Bulanan'],
            ['code' => 'QUARTERLY',  'name' => 'Triwulanan'],
            ['code' => 'SEMESTER',   'name' => 'Semester'],
            ['code' => 'YEARLY',     'name' => 'Tahunan'],
        ];

        foreach ($items as $item) {
            DB::table('refferenceItems')->insert([
                'Refference_id'  => $referenceId,
                'Code'           => $item['code'],
                'Name'           => $item['name'],
                'CreateBy'       => 1,
                'CreateDate'     => $now,
                'CreateTerminal' => 'system',
                'UpdateBy'       => 1,
                'UpdateDate'     => $now,
                'UpdateTerminal' => 'system',
            ]);
        }
    }
}
