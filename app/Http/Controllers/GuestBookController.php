<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGroupGuestRequest;
use App\Models\GroupGuesses;
use App\Models\Location;
use App\Models\MemberGuesses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GuestBookController extends Controller
{
    public function show($locationId, $token)
    {
        // Verify token matches location
        $expectedToken = md5($locationId.'_guestbook_'.config('app.key'));

        if ($token !== $expectedToken) {
            abort(403, 'Invalid access token');
        }

        $location = Location::with('locationLibrary')->findOrFail($locationId);

        // Get reference data
        $genders = DB::table('jenis_kelamin')->select('ID', 'Name')->get();
        $professions = DB::table('master_pekerjaan')->select('id', 'Pekerjaan')->get();
        $educations = DB::table('master_pendidikan')->select('id', 'nama')->get();

        return view('pages.guestbook.form', compact(
            'location',
            'genders',
            'professions',
            'educations'
        ));
    }

    public function store(Request $request, $locationId, $token)
    {
        // Verify token
        $expectedToken = md5($locationId.'_guestbook_'.config('app.key'));

        if ($token !== $expectedToken) {
            abort(403, 'Invalid access token');
        }

        // Check if it's a group submission
        $isGroup = $request->boolean('is_group');

        if ($isGroup) {
            $validated = $request->validate([
                'nama' => 'required|string|max:100',
                'penanggung_jawab' => 'required|string|max:100',
                'jumlah_anggota' => 'required|integer|min:2',
                'kontak' => 'nullable|string|max:100',
            ]);

            $location = Location::findOrFail($locationId);

            // Store group information
            $groupInfo = "Kunjungan Rombongan\n";
            $groupInfo .= "Penanggung Jawab: {$validated['penanggung_jawab']}\n";
            $groupInfo .= "Jumlah Peserta: {$validated['jumlah_anggota']}";
            if (! empty($validated['kontak'])) {
                $groupInfo .= "\nKontak: {$validated['kontak']}";
            }

            MemberGuesses::create([
                'Nama' => $validated['nama'],
                'NoAnggota' => null,
                'JenisKelamin_id' => 1, // Default value for group
                'Profesi_id' => 1, // Default value for group
                'PendidikanTerakhir_id' => 1, // Default value for group
                // 'TujuanKunjungan_Id' => $validated['tujuan_kunjungan_id'],
                'Location_Id' => $locationId,
                'LOCATIONLOANS_ID' => $location->LocationLibrary_id,
                'Information' => $groupInfo,
                'CreateDate' => now(),
                'CreateTerminal' => $request->ip(),
            ]);

            return redirect()->route('guestbook.thankyou', [$locationId, $token]);
        }

        // Individual visitor validation
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_anggota' => 'nullable|string|max:50',
            'jenis_kelamin_id' => 'required|integer|exists:jenis_kelamin,ID',
            'profesi_id' => 'required|integer|exists:master_pekerjaan,id',
            'pendidikan_id' => 'required|integer|exists:master_pendidikan,id',
            'alamat' => 'nullable|string|max:255',
        ]);

        $location = Location::findOrFail($locationId);

        // Generate NoPengunjung for non-members
        $noPengunjung = null;
        if (empty($validated['no_anggota'])) {
            // Format: GST{YYYYMM}{XX}{LocationId}
            // Example: GST202508NW485
            $yearMonth = now()->format('Ym');
            $locationCode = 'NW'; // You can customize this based on location
            $noPengunjung = "GST{$yearMonth}{$locationCode}{$locationId}";
        }

        MemberGuesses::create([
            'Nama' => $validated['nama'],
            'NoAnggota' => $validated['no_anggota'],
            'JenisKelamin_id' => $validated['jenis_kelamin_id'],
            'Profesi_id' => $validated['profesi_id'],
            'PendidikanTerakhir_id' => $validated['pendidikan_id'],
            'Alamat' => $validated['alamat'] ?? null,
            'Location_Id' => $locationId,
            'LOCATIONLOANS_ID' => $location->LocationLibrary_id,
            'NoPengunjung' => $noPengunjung,
            'CreateDate' => now(),
            'CreateTerminal' => $request->ip(),
            'UpdateDate' => now(),
            'UpdateTerminal' => $request->ip(),
        ]);

        return redirect()->route('guestbook.thankyou', [$locationId, $token]);
    }

    public function generateToken($locationId)
    {
        $location = Location::findOrFail($locationId);

        // Verify user has access to this library
        $user = Auth::user();
        $hasAccess = DB::table('userloclibforcol')
            ->where('User_id', $user->ID)
            ->where('LocLib_id', $location->LocationLibrary_id)
            ->exists();

        if (! $hasAccess) {
            abort(403, 'Anda tidak memiliki akses ke perpustakaan ini');
        }

        $token = md5($locationId.'_guestbook_'.config('app.key'));
        $url = route('guestbook.show', [$locationId, $token]);

        return response()->json([
            'success' => true,
            'token' => $token,
            'url' => $url,
        ]);
    }

    public function getMemberInfo(Request $request)
    {
        $memberNumber = $request->input('member_number');

        if (! $memberNumber) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor anggota diperlukan',
            ], 400);
        }

        $member = DB::table('members')
            ->leftJoin('jenis_kelamin', 'members.Sex_id', '=', 'jenis_kelamin.ID')
            ->where('members.MemberNo', $memberNumber)
            ->select(
                'members.MemberNo',
                'members.Fullname',
                'members.Sex_id',
                'members.Agama_id',
                'members.PhotoUrl',
                'jenis_kelamin.Name as JenisKelamin'
            )
            ->first();

        if (! $member) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak ditemukan',
            ], 404);
        }

        if ($member->Sex_id === 1) {
            $placeholder = asset('assets/images/user/man.png');
        } else {
            $placeholder = $member->Agama_id ? asset('assets/images/user/hijab.png') : asset('assets/images/user/girl.png');
        }

        return response()->json([
            'success' => true,
            'data' => [
                'no_anggota' => $member->MemberNo,
                'nama' => $member->Fullname,
                'jenis_kelamin_id' => $member->Sex_id,
                'jenis_kelamin' => $member->JenisKelamin,
                'photo_url' =>  env('APP_INLISLITE3_URL').'/uploaded_files/foto_anggota/'.$member->PhotoUrl,
                'placeholder_image' => $placeholder,
            ],
        ]);
    }

    public function storeMemberVisit(Request $request, $locationId, $token)
    {
        // Verify token
        $expectedToken = md5($locationId.'_guestbook_'.config('app.key'));

        if ($token !== $expectedToken) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid access token',
            ], 403);
        }

        $validated = $request->validate([
            'no_anggota' => 'required|string|max:50',
            'nama' => 'required|string|max:100',
            'jenis_kelamin_id' => 'required|integer|exists:jenis_kelamin,ID',
        ]);

        // Check if member has already visited today
        $existingVisit = MemberGuesses::where('NoAnggota', $validated['no_anggota'])
            ->where('Location_Id', $locationId)
            ->whereDate('CreateDate', now()->toDateString())
            ->first();

        if ($existingVisit) {
            return response()->json([
                'success' => false,
                'already_visited' => true,
                'message' => 'Anda sudah pernah berkunjung hari ini',
                'visit_time' => $existingVisit->CreateDate,
            ]);
        }

        $location = Location::findOrFail($locationId);

        MemberGuesses::create([
            'NoAnggota' => $validated['no_anggota'],
            'Nama' => $validated['nama'],
            'JenisKelamin_id' => $validated['jenis_kelamin_id'],
            'TujuanKunjungan_Id' => null,
            'Location_Id' => $locationId,
            'LOCATIONLOANS_ID' => $location->LocationLibrary_id,
            'CreateDate' => now(),
            'CreateTerminal' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data kunjungan berhasil disimpan',
            'redirect_url' => route('guestbook.thankyou', [$locationId, $token]),
        ]);
    }

    public function thankYou($locationId, $token)
    {
        // Verify token matches location
        $expectedToken = md5($locationId.'_guestbook_'.config('app.key'));

        if ($token !== $expectedToken) {
            abort(403, 'Invalid access token');
        }

        $location = Location::with('locationLibrary')->findOrFail($locationId);

        return view('pages.guestbook.thankyou', compact('location'));
    }

    public function storeGroupVisit(StoreGroupGuestRequest $request, $locationId, $token)
    {
        // Verify token
        $expectedToken = md5($locationId.'_guestbook_'.config('app.key'));

        if ($token !== $expectedToken) {
            abort(403, 'Invalid access token');
        }

        $location = Location::findOrFail($locationId);
        $validated = $request->validated();

        // Generate NoPengunjung for group
        // Format: GRP{YYYYMM}{0000X}
        $yearMonth = now()->format('Ym');
        $lastGroup = GroupGuesses::whereRaw("NoPengunjung LIKE 'GRP{$yearMonth}%'")
            ->orderBy('ID', 'desc')
            ->first();

        if ($lastGroup && preg_match('/GRP\d{6}0*(\d+)$/', $lastGroup->NoPengunjung, $matches)) {
            $sequence = intval($matches[1]) + 1;
        } else {
            $sequence = 1;
        }

        $noPengunjung = "GRP{$yearMonth}".str_pad($sequence, 4, '0', STR_PAD_LEFT);

        // Create group guest entry
        GroupGuesses::create([
            'NamaKetua' => $validated['nama_ketua'],
            'NomerTelponKetua' => $validated['nomor_telepon_ketua'],
            'AsalInstansi' => $validated['nama_instansi'],
            'AlamatInstansi' => $validated['alamat_instansi'],
            'TeleponInstansi' => $validated['telepon_instansi'] ?? null,
            'EmailInstansi' => $validated['email_instansi'] ?? null,
            'CountPersonel' => $validated['jumlah_personel'],
            'CountPNS' => $validated['count_pns'] ?? 0,
            'CountPSwasta' => $validated['count_pegawai_swasta'] ?? 0,
            'CountPeneliti' => $validated['count_peneliti'] ?? 0,
            'CountGuru' => $validated['count_guru'] ?? 0,
            'CountDosen' => $validated['count_dosen'] ?? 0,
            'CountPensiunan' => $validated['count_pensiunan'] ?? 0,
            'CountTNI' => $validated['count_tni'] ?? 0,
            'CountWiraswasta' => $validated['count_wiraswasta'] ?? 0,
            'CountPelajar' => $validated['count_pelajar'] ?? 0,
            'CountMahasiswa' => $validated['count_mahasiswa'] ?? 0,
            'CountLainnya' => $validated['count_lainnya'] ?? 0,
            'CountSD' => $validated['count_sd'] ?? 0,
            'CountSMP' => $validated['count_smp'] ?? 0,
            'CountSMA' => $validated['count_sma'] ?? 0,
            'CountD1' => $validated['count_d1'] ?? 0,
            'CountD2' => $validated['count_d2'] ?? 0,
            'CountD3' => $validated['count_d3'] ?? 0,
            'CountS1' => $validated['count_s1'] ?? 0,
            'CountS2' => $validated['count_s2'] ?? 0,
            'CountS3' => $validated['count_s3'] ?? 0,
            'CountLaki' => $validated['count_laki'] ?? 0,
            'CountPerempuan' => $validated['count_perempuan'] ?? 0,
            'Location_ID' => $locationId,
            'LocationLoans_ID' => $location->LocationLibrary_id,
            'NoPengunjung' => $noPengunjung,
            'CreateDate' => now(),
            'CreateTerminal' => $request->ip(),
            'UpdateDate' => now(),
            'UpdateTerminal' => $request->ip(),
        ]);

        return redirect()->route('guestbook.thankyou', [$locationId, $token])
            ->with('success', 'Data kunjungan rombongan berhasil disimpan!');
    }
}
