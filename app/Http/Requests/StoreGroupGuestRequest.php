<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class StoreGroupGuestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_ketua' => 'required|string|max:100',
            'nomor_telepon_ketua' => 'required|string|max:20',
            'nama_instansi' => 'required|string|max:200',
            'alamat_instansi' => 'required|string|max:500',
            'telepon_instansi' => 'nullable|string|max:20',
            'email_instansi' => 'nullable|email|max:100',
            'jumlah_personel' => 'required|integer|min:1',

            // Gender details (required - this determines total personel)
            'count_laki' => 'required|integer|min:0',
            'count_perempuan' => 'required|integer|min:0',

            // Job details (supplementary data)
            'count_pns' => 'nullable|integer|min:0',
            'count_pegawai_swasta' => 'nullable|integer|min:0',
            'count_peneliti' => 'nullable|integer|min:0',
            'count_guru' => 'nullable|integer|min:0',
            'count_dosen' => 'nullable|integer|min:0',
            'count_pensiunan' => 'nullable|integer|min:0',
            'count_tni' => 'nullable|integer|min:0',
            'count_wiraswasta' => 'nullable|integer|min:0',
            'count_pelajar' => 'nullable|integer|min:0',
            'count_mahasiswa' => 'nullable|integer|min:0',
            'count_lainnya' => 'nullable|integer|min:0',

            // Education details (supplementary data)
            'count_sd' => 'nullable|integer|min:0',
            'count_smp' => 'nullable|integer|min:0',
            'count_sma' => 'nullable|integer|min:0',
            'count_d1' => 'nullable|integer|min:0',
            'count_d2' => 'nullable|integer|min:0',
            'count_d3' => 'nullable|integer|min:0',
            'count_s1' => 'nullable|integer|min:0',
            'count_s2' => 'nullable|integer|min:0',
            'count_s3' => 'nullable|integer|min:0',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $genderTotal = ($this->input('count_laki', 0) + $this->input('count_perempuan', 0));
            $jumlahPersonel = $this->input('jumlah_personel', 0);
            Log::debug('Validating Group Guest Request', [
                'count_laki' => $this->input('count_laki', 0),
                'count_perempuan' => $this->input('count_perempuan', 0),
                'jumlah_personel' => $jumlahPersonel,
            ]);

            Log::debug('Gender total: ' . $genderTotal . ', Jumlah personel: ' . $jumlahPersonel . ' BOOL: ' . ($genderTotal == $jumlahPersonel ? 'true' : 'false') );

            // Validate that total personel equals gender total
            if ($genderTotal != $jumlahPersonel) {
                $validator->errors()->add(
                    'jumlah_personel',
                    "Total personel ({$jumlahPersonel}) harus sama dengan jumlah jenis kelamin ({$genderTotal})"
                );
            }

            // Validate that gender total is at least 1
            if ($genderTotal < 1) {
                $validator->errors()->add(
                    'count_laki',
                    'Total jenis kelamin (Laki-laki + Perempuan) harus minimal 1 orang'
                );
            }
        });
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_ketua.required' => 'Nama ketua rombongan wajib diisi',
            'nomor_telepon_ketua.required' => 'Nomor telepon ketua rombongan wajib diisi',
            'nama_instansi.required' => 'Nama instansi/lembaga wajib diisi',
            'alamat_instansi.required' => 'Alamat instansi/lembaga wajib diisi',
            'jumlah_personel.required' => 'Jumlah personel wajib diisi',
            'jumlah_personel.min' => 'Jumlah personel minimal 1 orang',
            'email_instansi.email' => 'Format email tidak valid',
            'count_laki.required' => 'Jumlah laki-laki wajib diisi (minimal 0)',
            'count_perempuan.required' => 'Jumlah perempuan wajib diisi (minimal 0)',
        ];
    }

    /**
     * Get custom attribute names.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_ketua' => 'nama ketua rombongan',
            'nomor_telepon_ketua' => 'nomor telepon ketua',
            'nama_instansi' => 'nama instansi',
            'alamat_instansi' => 'alamat instansi',
            'telepon_instansi' => 'telepon instansi',
            'email_instansi' => 'email instansi',
            'jumlah_personel' => 'jumlah personel',
        ];
    }
}
