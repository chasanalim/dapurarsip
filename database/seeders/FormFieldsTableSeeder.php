<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FormField;

class FormFieldsTableSeeder extends Seeder
{
    public function run(): void
    {
        $formId = 1;

        $fields = [

            // Section 1
            [
                'label'        => 'Nama Institusi/Sekolah/OPD/TBM/Lainnya',
                'field_key'    => 'nama_institusi',
                'type'         => 'text',
                'section'      => 1,
                'col'          => 12,
                'required'     => true,
            ],

            // Section 2 - Koleksi Fisik
            [
                'label'        => 'Jumlah Judul Koleksi Tercetak',
                'field_key'    => 'jumlah_judul_koleksi_tercetak',
                'type'         => 'number',
                'section'      => 2,
                'col'          => 6,
                'required'     => true,
            ],
            [
                'label'        => 'Jumlah Eksemplar Koleksi Tercetak',
                'field_key'    => 'jumlah_eksemplar_koleksi_tercetak',
                'type'         => 'number',
                'section'      => 2,
                'col'          => 6,
                'required'     => true,
            ],

            // Section 3 - Digital
            [
                'label'        => 'Jumlah Judul Koleksi Digital',
                'field_key'    => 'jumlah_judul_koleksi_digital',
                'type'         => 'number',
                'section'      => 3,
                'col'          => 6,
                'required'     => true,
            ],
            [
                'label'        => 'Jumlah Eksemplar Koleksi Digital',
                'field_key'    => 'jumlah_eksemplar_koleksi_digital',
                'type'         => 'number',
                'section'      => 3,
                'col'          => 6,
                'required'     => true,
            ],

            // Section 4 - Kegiatan & Pemustaka
            [
                'label'        => 'Jumlah Peserta Kegiatan Literasi',
                'field_key'    => 'jumlah_peserta_kegiatan',
                'type'         => 'number',
                'section'      => 4,
                'col'          => 12,
                'required'     => false,
            ],
            [
                'label'        => 'Jumlah Pemustaka Luring/Daring',
                'field_key'    => 'jumlah_pemustaka_luring_daring',
                'type'         => 'number',
                'section'      => 4,
                'col'          => 6,
                'required'     => false,
            ],
            [
                'label'        => 'Jumlah Pemustaka Fasilitas TIK',
                'field_key'    => 'jumlah_pemustaka_fasilitas_tik',
                'type'         => 'number',
                'section'      => 4,
                'col'          => 6,
                'required'     => false,
            ],

            // Section 5 - Pemanfaatan
            [
                'label'        => 'Judul Koleksi Tercetak Dimanfaatkan',
                'field_key'    => 'judul_tercetak_dimanfaatkan',
                'type'         => 'number',
                'section'      => 5,
                'col'          => 6,
                'required'     => false,
            ],
            [
                'label'        => 'Eksemplar Koleksi Tercetak Dimanfaatkan',
                'field_key'    => 'eksemplar_tercetak_dimanfaatkan',
                'type'         => 'number',
                'section'      => 5,
                'col'          => 6,
                'required'     => false,
            ],
            [
                'label'        => 'Judul Koleksi Digital Dimanfaatkan',
                'field_key'    => 'judul_digital_dimanfaatkan',
                'type'         => 'number',
                'section'      => 5,
                'col'          => 6,
                'required'     => false,
            ],
            [
                'label'        => 'Eksemplar Koleksi Digital Dimanfaatkan',
                'field_key'    => 'eksemplar_digital_dimanfaatkan',
                'type'         => 'number',
                'section'      => 5,
                'col'          => 6,
                'required'     => false,
            ],
        ];

        $order = 1;

        foreach ($fields as $f) {
            FormField::create([
                'form_id'       => $formId,
                'field_key'     => $f['field_key'],
                'label'         => $f['label'],
                'type'          => $f['type'],
                'order'         => $order++,
                'section_index' => $f['section'],
                'column_span'   => $f['col'],
                'is_required'   => $f['required'],
                'options'       => null,
            ]);
        }
    }
}
