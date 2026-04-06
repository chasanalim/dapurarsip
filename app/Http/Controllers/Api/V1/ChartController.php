<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CollectionLoanItem;
use App\Models\GroupGuesses;
use App\Models\MemberGuesses;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function catalogGrowthMonthly(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        $year = $request->year ?? date('Y');
        $type = $request->type ?? 'cetak';

        if ($type === 'digital') {
            return response()->json([
                'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'totals' => [12500, 13250, 14100, 14950, 15800, 16650, 17600, 18650, 19500, 20400, 21250, 22100],
                'growth' => [750, 750, 850, 850, 850, 850, 950, 1050, 850, 900, 850, 850],
                'allTotal' => 22100,
            ]);
        }

        $baseTotal = DB::table('catalogs')
            ->whereYear('CreateDate', '<', $year)
            ->count();

        $monthlyRows = DB::table('catalogs')
            ->selectRaw('MONTH(CreateDate) AS month_num, DATE_FORMAT(CreateDate, "%b") AS month, COUNT(*) as monthly_count')
            ->whereYear('CreateDate', $year)
            ->groupBy('month_num', 'month')
            ->get();

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $totals = $growth = [];
        $runningTotal = $baseTotal;
        $monthlyMap = $monthlyRows->keyBy('month_num');

        foreach (range(1, 12) as $m) {
            $monthlyAdd = $monthlyMap[$m]->monthly_count ?? 0;
            $runningTotal += $monthlyAdd;

            $totals[] = $runningTotal;
            $growth[] = $monthlyAdd;
        }

        return response()->json([
            'months' => $months,
            'totals' => $totals,
            'growth' => $growth,
            'allTotal' => $runningTotal,
        ]);
    }

    public function collectionGrowthMonthly(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:' . date('Y'),
        ]);

        $year = $request->year ?? date('Y');
        $type = $request->type ?? 'cetak';

        if ($type === 'digital') {
            return response()->json([
                'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'totals' => [85000, 87200, 89500, 91800, 94000, 96300, 98800, 101500, 103800, 106200, 108500, 110800],
                'growth' => [2200, 2200, 2300, 2300, 2200, 2300, 2500, 2700, 2300, 2400, 2300, 2300],
                'allTotal' => 110800,
            ]);
        }

        $baseTotal = DB::table('collections')
            ->whereYear('CreateDate', '<', $year)
            ->count();

        $monthlyRows = DB::table('collections')
            ->selectRaw('MONTH(CreateDate) AS month_num, DATE_FORMAT(CreateDate, "%b") AS month, COUNT(*) as monthly_count')
            ->whereYear('CreateDate', $year)
            ->groupBy('month_num', 'month')
            ->get();

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $totals = $growth = [];
        $runningTotal = $baseTotal;
        $monthlyMap = $monthlyRows->keyBy('month_num');

        foreach (range(1, 12) as $m) {
            $monthlyAdd = $monthlyMap[$m]->monthly_count ?? 0;
            $runningTotal += $monthlyAdd;

            $totals[] = $runningTotal;
            $growth[] = $monthlyAdd;
        }

        return response()->json([
            'months' => $months,
            'totals' => $totals,
            'growth' => $growth,
            'allTotal' => $runningTotal,
        ]);
    }

    public function catalogCollectionByLocation(Request $request)
    {
        $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $month = $request->month ?? date('m');
        $year = $request->year ?? date('Y');
        $date = Carbon::parse($year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01')->endOfMonth()->toDateString();
        $type = $request->type ?? 'cetak';

        switch ($type) {
            case 'digital':
                return response()->json([
                    [
                        'ID' => 1,
                        'Name' => 'Perpustakaan Umum Kota Kediri',
                        'total_collections' => 1200,
                        'total_catalogs' => 800,
                    ],
                    [
                        'ID' => 2,
                        'Name' => 'Perpustakaan Keliling',
                        'total_collections' => 950,
                        'total_catalogs' => 600,
                    ],
                    [
                        'ID' => 3,
                        'Name' => 'Pojok Baca Masyarakat',
                        'total_collections' => 700,
                        'total_catalogs' => 500,
                    ],
                    [
                        'ID' => 4,
                        'Name' => 'Taman Baca Masyarakat Pakelan',
                        'total_collections' => 300,
                        'total_catalogs' => 250,
                    ],
                    [
                        'ID' => 5,
                        'Name' => 'Taman Baca Masyarakat Semampir',
                        'total_collections' => 150,
                        'total_catalogs' => 100,
                    ],
                ]);

                break;
            case 'cetak':
                // Query to get total collections and catalogs by location library up to the specified date
                $data = DB::table('location_library as ll')
                    ->join('collections as col', 'col.Location_Library_id', '=', 'll.ID')
                    ->where('col.CreateDate', '<=', '2026-01-31')
                    ->select(
                        'll.ID',
                        'll.Name',
                        DB::raw('COUNT(col.ID) as total_collections'),
                        DB::raw('COUNT(DISTINCT col.Catalog_id) as total_catalogs')
                    )
                    ->groupBy('ll.ID', 'll.Name')
                    ->get();

                return response()->json($data);

                // For demonstration, returning static data
                return response()->json([
                    [
                        'ID' => 1,
                        'Name' => 'Perpustakaan Umum Kota Kediri',
                        'total_collections' => 1500,
                        'total_catalogs' => 1000,
                    ],
                    [
                        'ID' => 2,
                        'Name' => 'Perpustakaan Keliling',
                        'total_collections' => 1100,
                        'total_catalogs' => 750,
                    ],
                    [
                        'ID' => 3,
                        'Name' => 'Pojok Baca Masyarakat',
                        'total_collections' => 800,
                        'total_catalogs' => 600,
                    ],
                    [
                        'ID' => 4,
                        'Name' => 'Taman Baca Masyarakat Pakelan',
                        'total_collections' => 400,
                        'total_catalogs' => 300,
                    ],
                    [
                        'ID' => 5,
                        'Name' => 'Taman Baca Masyarakat Semampir',
                        'total_collections' => 200,
                        'total_catalogs' => 150,
                    ],
                ]);

                break;

            default:
                abort(400, 'Invalid type parameter');

                break;
        }
    }

    // PEMANFAATAN KATALOG CETAK DAN DIGITAL
    public function cetakLoanGrowthMonthly(Request $request)
    {
        $year = $request->input('year', date('Y'));

        $dateColumn = 'collectionloanitems.LoanDate';
        $returnDateColumn = 'collectionloanitems.ActualReturn';

        // ===================== DIPINJAM =====================

        // Jumlah katalog dipinjam
        $catalogLoan = CollectionLoanItem::join('collections', 'collections.ID', '=', 'collectionloanitems.Collection_id')
            // ->where('collectionloanitems.LoanStatus', 'Loan')
            ->whereYear($dateColumn, $year)
            ->selectRaw('MONTH(' . $dateColumn . ') as month, COUNT(DISTINCT collections.Catalog_id) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Jumlah eksemplar dipinjam
        $collectionLoan = CollectionLoanItem::join('collections', 'collections.ID', '=', 'collectionloanitems.Collection_id')
            // ->where('collectionloanitems.LoanStatus', 'Loan')
            ->whereYear($dateColumn, $year)
            ->selectRaw('MONTH(' . $dateColumn . ') as month, COUNT(collections.ID) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // ===================== DIKEMBALIKAN =====================

        // Jumlah katalog dikembalikan
        $catalogReturn = CollectionLoanItem::join('collections', 'collections.ID', '=', 'collectionloanitems.Collection_id')
            // ->where('collectionloanitems.LoanStatus', 'Return')
            ->whereYear($returnDateColumn, $year)
            ->selectRaw('MONTH(' . $returnDateColumn . ') as month, COUNT(DISTINCT collections.Catalog_id) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Jumlah eksemplar dikembalikan
        $collectionReturn = CollectionLoanItem::join('collections', 'collections.ID', '=', 'collectionloanitems.Collection_id')
            // ->where('collectionloanitems.LoanStatus', 'Return')
            ->whereYear($returnDateColumn, $year)
            ->selectRaw('MONTH(' . $returnDateColumn . ') as month, COUNT(collections.ID) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $result = [
            'catalogLoan' => [],
            'collectionLoan' => [],
            'catalogReturn' => [],
            'collectionReturn' => [],
        ];

        for ($m = 1; $m <= 12; $m++) {
            $result['catalogLoan'][] = $catalogLoan[$m] ?? 0;
            $result['collectionLoan'][] = $collectionLoan[$m] ?? 0;
            $result['catalogReturn'][] = $catalogReturn[$m] ?? 0;
            $result['collectionReturn'][] = $collectionReturn[$m] ?? 0;
        }

        return response()->json($result);
    }

    // TREN KUNJUNGAN PERPUSTAKAAN
    public function loanCatalogCollectionByLocation(Request $request)
    {
        $month = $request->month ?? date('n');
        $year = $request->year ?? date('Y');

        $rows = DB::table('location_library AS l')
            ->leftJoin('collectionloans AS cl', 'cl.LocationLibrary_id', '=', 'l.ID')
            ->leftJoin('collectionloanitems AS cli', function ($join) use ($year, $month) {
                $join->on('cli.CollectionLoan_id', '=', 'cl.ID')
                    ->whereYear('cli.LoanDate', $year)
                    ->whereMonth('cli.LoanDate', $month);
            })
            ->leftJoin('collections AS c', 'c.ID', '=', 'cli.Collection_id')
            ->select(
                'l.ID',
                'l.Name',
                DB::raw('COUNT(DISTINCT c.Catalog_id) AS total_catalogs'),
                DB::raw('COUNT(c.ID) AS total_collections')
            )
            ->groupBy('l.ID', 'l.Name')
            ->havingRaw('COUNT(DISTINCT c.Catalog_id) > 0 OR COUNT(c.ID) > 0') // ⬅ filter hasil kosong
            ->get();

        return response()->json($rows);
    }

    // Tren Kunjungan Perpustakaan
    public function visitTrend(Request $request)
    {
        // ambil parameter dari request
        $year = $request->year ?? date('Y');
        $location_id = $request->location_id ?? null;

        // Inisialisasi array 12 bulan
        $anggota     = array_fill(0, 12, 0);
        $nonanggota  = array_fill(0, 12, 0);
        $rombongan   = array_fill(0, 12, 0);


        // QUERY MEMBER & NON MEMBER
        $queryMember = MemberGuesses::selectRaw('
                MONTH(CreateDate) AS month,
                NoAnggota,
                COUNT(*) AS total
            ')
            ->whereYear('CreateDate', $year);

        // filter lokasi jika dipilih
        if (!empty($location_id)) {
            $queryMember->where('Location_id', $location_id);
        }

        $dataMember = $queryMember
            ->groupBy('month', 'NoAnggota')
            ->get();


        foreach ($dataMember as $row) {
            $index = $row->month - 1;

            if (!empty($row->NoAnggota)) {
                // Anggota
                $anggota[$index] += $row->total;

            } else {
                // Non Anggota
                $nonanggota[$index] += $row->total;
            }

        }

        // QUERY ROMBONGAN 
        $queryGroup = GroupGuesses::selectRaw('
                MONTH(CreateDate) AS month,
                SUM(CountPersonel) AS total
            ')
            ->whereYear('CreateDate', $year);

        // filter lokasi jika dipilih
        if (!empty($location_id)) {
            $queryGroup->where('Location_id', $location_id);
        }

        $dataGroup = $queryGroup
            ->groupBy('month')
            ->get();


        foreach ($dataGroup as $row) {
            $index = $row->month - 1;
            $rombongan[$index] += $row->total;

        }

        // TOTAL PER BULAN
        $total = array_fill(0, 12, 0);

        for ($i = 0; $i < 12; $i++) {
            $total[$i] = $anggota[$i] + $nonanggota[$i] + $rombongan[$i];
        }

        return response()->json([
            'anggota'      => $anggota,
            'nonanggota'   => $nonanggota,
            'rombongan'    => $rombongan,
            'total'        => $total,
            'year'         => $year,
            'location_id'  => $location_id
        ]);
    }

    // Distribusi Pengunjung Anggota, Non Anggota, Rombongan
    public function visitorDistribution(Request $request)
    {
        $year = $request->year ?? date('Y');
        $location_id = $request->location_id ?? null;

        $memberQuery = MemberGuesses::whereYear('CreateDate', $year);

        // filter lokasi jika dipilih
        if (!empty($location_id)) {
            $memberQuery->where('Location_id', $location_id);
        }

        // Anggota
        $anggota = (clone $memberQuery)->whereNotNull('NoAnggota')->count();

        // Non Anggota
        $nonanggota = (clone $memberQuery)->whereNull('NoAnggota')->count();

        // Rombongan - HITUNG DARI SUM COUNTPERSONEL
        $groupQuery = GroupGuesses::whereYear('CreateDate', $year);

        if (!empty($location_id)) {
            $groupQuery->where('Location_id', $location_id);
        }

        $rombongan = (int) $groupQuery->sum('CountPersonel');

        // Response
        return response()->json([
            'anggota'     => $anggota,
            'nonanggota'  => $nonanggota,
            'rombongan'   => $rombongan,
            'year'        => $year,
            'location_id' => $location_id
        ]);
    }

    // Demografi Pengunjung(Anggota) Berdasarkan Usia
    public function ageGenderDistribution(Request $request)
    {
        $year = $request->year ?? date('Y');
        $location_id = $request->location_id ?? null;

        // Query dasar
        $query = MemberGuesses::select(
            'members.DateOfBirth',
            'members.Sex_id'
        )
        ->join('members', 'members.MemberNo', '=', 'memberguesses.NoAnggota')
        ->whereYear('memberguesses.CreateDate', $year);

        // Filter lokasi jika ada
        if (!empty($location_id)) {
            $query->where('memberguesses.Location_id', $location_id);
        }

        $data = $query->get();

        // Range umur
        $ranges = [
            '0-12' => ['male' => 0, 'female' => 0],
            '13-17' => ['male' => 0, 'female' => 0],
            '18-25' => ['male' => 0, 'female' => 0],
            '26-40' => ['male' => 0, 'female' => 0],
            '41-60' => ['male' => 0, 'female' => 0],
            '60+' => ['male' => 0, 'female' => 0],
        ];

        foreach ($data as $row) {

            if (!$row->DateOfBirth) {
                continue;
            }

            $age = \Carbon\Carbon::parse($row->DateOfBirth)->age;

            $sex = ($row->Sex_id == 1) ? 'male' : 'female';

            if ($age <= 12) {
                $ranges['0-12'][$sex]++;
            } elseif ($age <= 17) {
                $ranges['13-17'][$sex]++;
            } elseif ($age <= 25) {
                $ranges['18-25'][$sex]++;
            } elseif ($age <= 40) {
                $ranges['26-40'][$sex]++;
            } elseif ($age <= 60) {
                $ranges['41-60'][$sex]++;
            } else {
                $ranges['60+'][$sex]++;
            }
        }

        return response()->json([
            'ranges' => $ranges,
            'year' => $year,
            'location_id' => $location_id,
        ]);
    }

    public function genderMembership(Request $request)
    {
        $year = $request->year ?? date('Y');
        $location_id = $request->location_id ?? null;

        // Inisialisasi hasil
        $result = [
            'male' => ['member' => 0, 'non_member' => 0, 'group' => 0],
            'female' => ['member' => 0, 'non_member' => 0, 'group' => 0],
        ];

        // ==================== MEMBER GUESTS ====================
        // Query dasar untuk anggota dan non-anggota
        $query = MemberGuesses::select(
            'memberguesses.JenisKelamin_id',
            'memberguesses.NoAnggota',
            'members.Sex_id'
        )
        ->leftJoin('members', 'members.MemberNo', '=', 'memberguesses.NoAnggota')
        ->whereYear('memberguesses.CreateDate', $year);

        // Filter lokasi jika dipilih
        if (!empty($location_id)) {
            $query->where('memberguesses.Location_id', $location_id);
        }

        $data = $query->get();

        foreach ($data as $row) {
            $isMember = !empty($row->NoAnggota);

            if ($isMember) {
                // Gender dari tabel members
                $gender = ($row->Sex_id == 1) ? 'male' : 'female';
                $result[$gender]['member']++;

            } else {
                // Gender dari tabel memberguesses
                $gender = ($row->JenisKelamin_id == 1) ? 'male' : 'female';
                $result[$gender]['non_member']++;
            }
        }

        // ==================== GROUP GUESTS ====================
        // Query untuk rombongan (menggunakan CountLaki dan CountPerempuan)
        $groupQuery = GroupGuesses::whereYear('CreateDate', $year);

        if (!empty($location_id)) {
            $groupQuery->where('Location_id', $location_id);
        }

        $groupData = $groupQuery->selectRaw('
            SUM(CountLaki) as total_male,
            SUM(CountPerempuan) as total_female
        ')->first();

        if ($groupData) {
            $result['male']['group'] = $groupData->total_male ?? 0;
            $result['female']['group'] = $groupData->total_female ?? 0;
        }

        return response()->json([
            'year' => $year,
            'location_id' => $location_id,
            'gender' => $result,
        ]);
    }

    public function jobCategory(Request $request)
    {
        $year = $request->year ?? now()->year;
        $location_id = $request->location_id ?? null;

        // ==================== DARI MEMBER GUESTS ====================
        $memberQuery = MemberGuesses::select(
            'master_pekerjaan.Pekerjaan as pekerjaan',
            DB::raw('COUNT(*) as total')
        )
        ->join('master_pekerjaan', 'master_pekerjaan.id', '=', 'memberguesses.Profesi_id')
        ->whereYear('memberguesses.CreateDate', $year);

        if (!empty($location_id)) {
            $memberQuery->where('memberguesses.Location_id', $location_id);
        }

        $memberJobs = $memberQuery
            ->groupBy('memberguesses.Profesi_id', 'master_pekerjaan.Pekerjaan')
            ->orderBy('total', 'DESC')
            ->get();

        // ==================== DARI GROUP GUESTS ====================
        // Mapping kolom GroupGuesses ke nama profesi
        $groupJobsMapping = [
            'CountPNS' => 'PNS',
            'CountPSwasta' => 'Pegawai Swasta',
            'CountPeneliti' => 'Peneliti',
            'CountGuru' => 'Guru',
            'CountDosen' => 'Dosen',
            'CountPensiunan' => 'Pensiunan',
            'CountTNI' => 'TNI',
            'CountWiraswasta' => 'Wiraswasta',
            'CountPelajar' => 'Pelajar',
            'CountMahasiswa' => 'Mahasiswa',
            'CountLainnya' => 'Lainnya',
        ];

        $groupQuery = GroupGuesses::whereYear('CreateDate', $year);

        if (!empty($location_id)) {
            $groupQuery->where('Location_id', $location_id);
        }

        // Build selectRaw untuk sum semua kolom
        $selectParts = [];
        foreach (array_keys($groupJobsMapping) as $column) {
            $selectParts[] = "SUM(`$column`) as `$column`";
        }

        $groupData = $groupQuery->selectRaw(implode(', ', $selectParts))->first();

        // ==================== GABUNGKAN HASIL ====================
        // Convert member jobs ke array
        $jobsArray = [];
        foreach ($memberJobs as $job) {
            $jobsArray[$job->pekerjaan] = $job->total;
        }

        // Tambahkan data dari group
        if ($groupData) {
            foreach ($groupJobsMapping as $column => $jobName) {
                $count = $groupData->{$column} ?? 0;
                if ($count > 0) {
                    if (isset($jobsArray[$jobName])) {
                        $jobsArray[$jobName] += $count;
                    } else {
                        $jobsArray[$jobName] = $count;
                    }
                }
            }
        }

        // Sort descending
        arsort($jobsArray);

        return response()->json([
            'year' => $year,
            'location_id' => $location_id,
            'categories' => array_keys($jobsArray),
            'values' => array_values($jobsArray),
        ]);
    }

    public function visitorHeatmap(Request $request)
    {
        $year = $request->year ?? now()->year;
        $month = $request->month ?? now()->month;
        $location_id = $request->location_id ?? null;

        // Jam range (07–08 s/d 16–17)
        $hourRanges = [
            '07–08' => [7, 8],
            '08–09' => [8, 9],
            '09–10' => [9, 10],
            '10–11' => [10, 11],
            '11–12' => [11, 12],
            '12–13' => [12, 13],
            '13–14' => [13, 14],
            '14–15' => [14, 15],
            '15–16' => [15, 16],
            '16–17' => [16, 17],
        ];

        $days = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        // Query MEMBER GUESTS (termasuk anggota dan non-anggota)
        $queryMember = MemberGuesses::whereYear('CreateDate', $year)
            ->whereMonth('CreateDate', $month);

        if (!empty($location_id)) {
            $queryMember->where('Location_id', $location_id);
        }

        $memberVisitors = $queryMember
            ->selectRaw('
            DAYOFWEEK(CreateDate) as day,
            HOUR(CreateDate) as hour,
            COUNT(*) as total
        ')
            ->groupBy('day', 'hour')
            ->get();

        // Query GROUP GUESTS (rombongan)
        $queryGroup = GroupGuesses::whereYear('CreateDate', $year)
            ->whereMonth('CreateDate', $month);

        if (!empty($location_id)) {
            $queryGroup->where('Location_id', $location_id);
        }

        $groupVisitors = $queryGroup
            ->selectRaw('
            DAYOFWEEK(CreateDate) as day,
            HOUR(CreateDate) as hour,
            SUM(CountPersonel) as total
        ')
            ->groupBy('day', 'hour')
            ->get();

        // Gabungkan kedua hasil
        $allVisitors = $memberVisitors->concat($groupVisitors);

        $series = [];

        foreach ($days as $dayNumber => $dayName) {

            $data = [];

            foreach ($hourRanges as $label => [$start, $end]) {

                // MySQL DAYOFWEEK: Minggu = 1, Senin = 2, ... Sabtu = 7
                $mysqlDay = $dayNumber == 7 ? 1 : $dayNumber + 1;

                $count = $allVisitors
                    ->where('day', $mysqlDay)
                    ->where('hour', '>=', $start)
                    ->where('hour', '<', $end)
                    ->sum('total');

                $data[] = [
                    'x' => $label,
                    'y' => $count,
                ];
            }

            $series[] = [
                'name' => $dayName,
                'data' => $data,
            ];
        }

        return response()->json($series);
    }
}
