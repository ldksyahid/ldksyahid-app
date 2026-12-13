<?php

namespace App\Support;

class LetterRegistry
{
    public const KODE_JENIS = [
        'izin-orang-tua'                      => ['kode' => 'Ph',    'sifat' => 'e'],
        'peminjaman-alat'                     => ['kode' => 'Ph',    'sifat' => 'e'],
        'peminjaman-tempat-kampus'            => ['kode' => 'Ph',    'sifat' => 'e'],
        'peminjaman-tempat-fakultas'          => ['kode' => 'Ph',    'sifat' => 'e'],
        'peminjaman-tempat-luar-kampus'       => ['kode' => 'Ph',    'sifat' => 'e'],
        'permohonan-bantuan-dana'             => ['kode' => 'Ph',    'sifat' => 'e'],
        'permohonan-izin-luar-kampus'         => ['kode' => 'Ph',    'sifat' => 'e'],
        'surat-rekomendasi'                   => ['kode' => 'SR',    'sifat' => 'e'],
        'surat-undangan'                      => ['kode' => 'Und',   'sifat' => null],
        'surat-aktif-organisasi'              => ['kode' => 'S.Ket', 'sifat' => 'e'],
        'permohonan-pemateri'                 => ['kode' => 'Ph',    'sifat' => 'e'],
        'permohonan-sambutan'                 => ['kode' => 'Ph',    'sifat' => 'e'],
        'surat-izin-buka-stand'               => ['kode' => 'Ph',    'sifat' => 'i'],
        'surat-izin-pengambilan-gambar-video' => ['kode' => 'Ph',    'sifat' => 'i'],
        'surat-kunjungan-lembaga'             => ['kode' => 'Ph',    'sifat' => 'e'],
        'surat-imbauan'                       => ['kode' => 'Pb',    'sifat' => 'e'],
        'kerja-sama-sponsorship'              => ['kode' => 'Ks',    'sifat' => 'e'],
        'surat-pemberitahuan'                 => ['kode' => 'Pb',    'sifat' => 'e'],
        'peminjaman-kendaraan'                => ['kode' => 'Ph',    'sifat' => 'i'],
        'permohonan-izin-berkegiatan-malam'   => ['kode' => 'Ph',    'sifat' => 'i'],
        'permohonan-tte-proposal'             => ['kode' => 'Ph',    'sifat' => 'i'],
    ];

    public const CATEGORIES = [
        'all'                  => ['label' => 'Semua Surat',        'icon' => 'fa-th-large'],
        'izin_peminjaman'      => ['label' => 'Izin & Peminjaman',  'icon' => 'fa-building-columns'],
        'permohonan_kemitraan' => ['label' => 'Permohonan & Mitra', 'icon' => 'fa-handshake'],
        'keterangan_undangan'  => ['label' => 'Keterangan & Undangan', 'icon' => 'fa-file-signature'],
    ];

    private const TYPES = [
        'izin-orang-tua' => [
            'label'       => 'Surat Izin Orang Tua',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-user-shield',
            'badge'       => 'Ph-e',
            'description' => 'Izin kepada orang tua/wali kader untuk mengikuti agenda kegiatan resmi LDK Syahid.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'hari_tanggal', 'waktu', 'tempat', 'berkas_lampiran'],
        ],
        'peminjaman-alat' => [
            'label'       => 'Surat Peminjaman Alat',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-tools',
            'badge'       => 'Ph-e',
            'description' => 'Permohonan peminjaman inventaris & perlengkapan operasional kegiatan.',
            'fields'      => ['kode_bidang', 'jenis_peminjaman', 'nama_acara', 'tema_acara', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat', 'daftar_alat'],
        ],
        'peminjaman-tempat-kampus' => [
            'label'       => 'Surat Peminjaman Fasilitas Kampus Bersama',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-landmark',
            'badge'       => 'Ph-e',
            'description' => 'Peminjaman fasilitas bersama kampus UIN Jakarta (Student Center, Aula, Lapangan).',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'nama_ketua_pelaksana', 'nim_ketua_pelaksana', 'fakultas_ketua_pelaksana', 'jurusan_ketua_pelaksana', 'no_hp_ketua_pelaksana', 'jumlah_peserta', 'susunan_acara', 'opsi_sponsor', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat_dipinjam'],
        ],
        'peminjaman-tempat-fakultas' => [
            'label'       => 'Surat Peminjaman Tempat Fakultas (Internal)',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-school',
            'badge'       => 'Ph-e',
            'description' => 'Peminjaman ruang kuliah, teater, atau aula internal di lingkungan fakultas UIN.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'nama_ketua_pelaksana', 'nim_ketua_pelaksana', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat_dipinjam'],
        ],
        'peminjaman-tempat-luar-kampus' => [
            'label'       => 'Surat Peminjaman Tempat Luar Kampus',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-map-marked-alt',
            'badge'       => 'Ph-e',
            'description' => 'Permohonan izin peminjaman tempat atau lokasi kegiatan di luar kampus.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'nama_ketua_pelaksana', 'nim_ketua_pelaksana', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat_dipinjam'],
        ],
        'permohonan-bantuan-dana' => [
            'label'       => 'Surat Permohonan Bantuan Dana',
            'category'    => 'permohonan_kemitraan',
            'icon'        => 'fa-hand-holding-usd',
            'badge'       => 'Ph-e',
            'description' => 'Pengajuan permohonan donasi atau bantuan sponsorship dana kegiatan.',
            'fields'      => ['kode_bidang', 'nama_program', 'ditujukan_kepada', 'keperluan', 'berkas_lampiran'],
        ],
        'permohonan-izin-luar-kampus' => [
            'label'       => 'Surat Permohonan Izin Kegiatan di Luar Kampus',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-bus',
            'badge'       => 'Ph-e',
            'description' => 'Permohonan izin kegiatan di luar kampus kepada Wakil Rektor Bidang Kemahasiswaan.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'hari_tanggal', 'waktu', 'tempat', 'alamat_tempat'],
        ],
        'surat-rekomendasi' => [
            'label'       => 'Surat Rekomendasi',
            'category'    => 'keterangan_undangan',
            'icon'        => 'fa-award',
            'badge'       => 'SR-e',
            'description' => 'Rekomendasi resmi pengurus untuk beasiswa, seleksi delegasi, atau perlombaan.',
            'fields'      => ['kode_bidang', 'nama', 'nim', 'fakultas', 'jurusan', 'jabatan', 'program_rekomendasi', 'pertimbangan'],
        ],
        'surat-undangan' => [
            'label'       => 'Surat Undangan',
            'category'    => 'keterangan_undangan',
            'icon'        => 'fa-envelope-open-text',
            'badge'       => 'Und-i/e',
            'description' => 'Undangan resmi menghadiri agenda acara untuk pihak internal maupun eksternal.',
            'fields'      => ['kode_bidang', 'jenis_undangan', 'nama_acara', 'tema_acara', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat'],
        ],
        'surat-aktif-organisasi' => [
            'label'       => 'Surat Keterangan Aktif Organisasi',
            'category'    => 'keterangan_undangan',
            'icon'        => 'fa-id-card',
            'badge'       => 'S.Ket-e',
            'description' => 'Keterangan resmi status keaktifan kepengurusan mahasiswa di UKM LDK Syahid.',
            'fields'      => ['kode_bidang', 'nama', 'ttl', 'nim', 'fakultas', 'jurusan', 'jabatan', 'keperluan', 'penyelenggara'],
        ],
        'permohonan-pemateri' => [
            'label'       => 'Surat Permohonan Narasumber / Pemateri',
            'category'    => 'permohonan_kemitraan',
            'icon'        => 'fa-chalkboard-teacher',
            'badge'       => 'Ph-e',
            'description' => 'Permohonan kesediaan menjadi pemateri/narasumber pada seminar, workshop, atau kajian.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat', 'materi'],
        ],
        'permohonan-sambutan' => [
            'label'       => 'Surat Permohonan Sambutan',
            'category'    => 'permohonan_kemitraan',
            'icon'        => 'fa-microphone-alt',
            'badge'       => 'Ph-e',
            'description' => 'Permohonan kata sambutan dari pimpinan/tokoh dalam pembukaan kegiatan.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'ditujukan_kepada', 'jabatan_tujuan', 'hari_tanggal', 'waktu', 'tempat'],
        ],
        'surat-izin-buka-stand' => [
            'label'       => 'Surat Izin Buka Stand',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-store',
            'badge'       => 'Ph-i',
            'description' => 'Permohonan izin membuka stand/booth promosi, bazar kuliner, atau stand pameran.',
            'fields'      => ['kode_bidang', 'nama_acara', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat', 'keperluan'],
        ],
        'surat-izin-pengambilan-gambar-video' => [
            'label'       => 'Surat Izin Pengambilan Gambar / Video',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-camera',
            'badge'       => 'Ph-i',
            'description' => 'Izin dokumentasi peliputan, pengambilan foto, dan perekaman video resmi kegiatan.',
            'fields'      => ['kode_bidang', 'nama_acara', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat', 'keperluan'],
        ],
        'surat-kunjungan-lembaga' => [
            'label'       => 'Surat Kunjungan Lembaga / Studi Banding',
            'category'    => 'permohonan_kemitraan',
            'icon'        => 'fa-people-arrows',
            'badge'       => 'Ph-e',
            'description' => 'Permohonan kunjungan silaturahmi, studi banding, atau audiensi ke lembaga lain.',
            'fields'      => ['kode_bidang', 'nama_kegiatan', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat', 'keperluan'],
        ],
        'surat-imbauan' => [
            'label'       => 'Surat Imbauan',
            'category'    => 'keterangan_undangan',
            'icon'        => 'fa-bullhorn',
            'badge'       => 'Pb-e',
            'description' => 'Surat imbauan dan arahan resmi pengurus kepada anggota atau civitas akademika.',
            'fields'      => ['kode_bidang', 'perihal_imbauan', 'ditujukan_kepada', 'poin_imbauan'],
        ],
        'kerja-sama-sponsorship' => [
            'label'       => 'Surat Kerja Sama / Sponsorship',
            'category'    => 'permohonan_kemitraan',
            'icon'        => 'fa-handshake',
            'badge'       => 'Ks-e',
            'description' => 'Permohonan kemitraan, media partner, atau kerja sama sponsorship dengan mitra.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'ditujukan_kepada', 'bentuk_kerjasama', 'berkas_lampiran'],
        ],
        'surat-pemberitahuan' => [
            'label'       => 'Surat Pemberitahuan',
            'category'    => 'keterangan_undangan',
            'icon'        => 'fa-bell',
            'badge'       => 'Pb-e',
            'description' => 'Pemberitahuan resmi mengenai kegiatan kepada pengamanan atau pihak terkait.',
            'fields'      => ['kode_bidang', 'nama_kegiatan', 'ditujukan_kepada', 'hari_tanggal', 'waktu', 'tempat'],
        ],
        'peminjaman-kendaraan' => [
            'label'       => 'Surat Peminjaman Kendaraan',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-bus',
            'badge'       => 'Ph-i',
            'description' => 'Permohonan peminjaman kendaraan/bus operasional kampus kepada Kepala Biro AUK.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'nama_kendaraan', 'hari_tanggal', 'waktu', 'tempat', 'jumlah_peserta', 'narahubung'],
        ],
        'permohonan-izin-berkegiatan-malam' => [
            'label'       => 'Surat Permohonan Izin Berkegiatan Malam',
            'category'    => 'izin_peminjaman',
            'icon'        => 'fa-moon',
            'badge'       => 'Ph-i',
            'description' => 'Permohonan izin berkegiatan malam bagi panitia & peserta kepada Wakil Rektor Kemahasiswaan.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'nama_ketua_pelaksana', 'nim_ketua_pelaksana', 'fakultas_ketua_pelaksana', 'jurusan_ketua_pelaksana', 'hari_tanggal', 'waktu', 'tempat', 'jumlah_peserta', 'no_hp_ketua_pelaksana', 'susunan_acara', 'opsi_sponsor'],
        ],
        'permohonan-tte-proposal' => [
            'label'       => 'Surat Permohonan TTE Proposal',
            'category'    => 'permohonan_kemitraan',
            'icon'        => 'fa-file-signature',
            'badge'       => 'Ph-i',
            'description' => 'Permohonan tanda tangan (TTE) proposal kegiatan kepada Wakil Rektor Bidang Kemahasiswaan.',
            'fields'      => ['kode_bidang', 'nama_acara', 'tema_acara', 'hari_tanggal', 'waktu', 'tempat', 'berkas_lampiran'],
        ],
    ];

    public static function all(): array
    {
        return self::TYPES;
    }

    public static function categories(): array
    {
        return self::CATEGORIES;
    }

    public static function exists(string $type): bool
    {
        return isset(self::TYPES[$type]);
    }

    public static function get(string $type): ?array
    {
        return self::TYPES[$type] ?? null;
    }

    public static function getLabel(string $type): string
    {
        return self::TYPES[$type]['label'] ?? $type;
    }

    public static function getFields(string $type): array
    {
        return self::TYPES[$type]['fields'] ?? [];
    }

    public static function getKodeJenis(string $type): ?array
    {
        return self::KODE_JENIS[$type] ?? null;
    }

    public static function getValidationRules(string $type): ?array
    {
        if (!isset(self::TYPES[$type])) {
            return null;
        }

        $rules = ['jenis_surat' => 'required|string'];

        foreach (self::TYPES[$type]['fields'] as $field) {
            if ($field === 'kode_bidang') {
                $rules[$field] = 'required|string|max:20';
            } elseif ($field === 'berkas_lampiran') {
                $rules[$field] = $type === 'permohonan-tte-proposal'
                    ? 'required_without:old_berkas_lampiran|nullable|file|mimes:pdf,doc,docx,zip|max:20480'
                    : 'nullable|file|mimes:pdf,doc,docx,zip|max:20480';
                $rules['old_berkas_lampiran'] = 'nullable|string';
            } elseif ($field === 'nim_ketua_pelaksana') {
                $rules[$field] = 'required|string|max:30|regex:/^[0-9]+$/';
            } elseif (in_array($field, ['jenis_undangan', 'jenis_peminjaman'])) {
                $rules[$field] = 'required|in:internal,eksternal';
            } elseif (in_array($field, ['hari_tanggal', 'tanggal_mulai', 'tanggal_selesai'])) {
                $rules[$field] = 'required|string|max:100';
            } elseif (in_array($field, ['daftar_alat', 'keperluan', 'pertimbangan', 'bentuk_kerjasama', 'materi', 'poin_imbauan'])) {
                $rules[$field] = 'required|string|max:2000';
            } else {
                $rules[$field] = 'required|string|max:255';
            }
        }

        if (in_array($type, ['peminjaman-tempat-kampus', 'permohonan-izin-berkegiatan-malam'], true)) {
            $rules['fakultas_ketua_pelaksana'] = 'required|string|max:255';
            $rules['jurusan_ketua_pelaksana'] = 'required|string|max:255';
            $rules['jumlah_peserta'] = 'required|string|max:100';
            $rules['no_hp_ketua_pelaksana'] = 'required|string|max:30';
            $rules['susunan_acara'] = [
                'required',
                function ($attribute, $value, $fail) {
                    if (is_array($value)) {
                        $activityCount = 0;

                        foreach ($value as $row) {
                            if (!is_array($row)) {
                                $fail('Format baris susunan acara tidak valid.');
                                return;
                            }

                            $isHeader = !empty($row['is_header']);
                            $waktu    = trim((string) ($row['waktu'] ?? ''));
                            $kegiatan = trim((string) ($row['kegiatan'] ?? ''));
                            $pengisi  = trim((string) ($row['pengisi'] ?? ''));

                            if ($isHeader) {
                                if ($kegiatan === '') {
                                    $fail('Judul sesi/hari pada susunan acara tidak boleh kosong.');
                                    return;
                                }
                                continue;
                            }

                            if ($waktu === '' || $kegiatan === '' || $pengisi === '') {
                                $fail('Setiap baris susunan acara wajib mengisi waktu, kegiatan, dan pengisi.');
                                return;
                            }

                            $activityCount++;
                        }

                        if ($activityCount === 0) {
                            $fail('Minimal harus ada 1 baris kegiatan dalam susunan acara.');
                        }

                        return;
                    }

                    if (!is_string($value) || mb_strlen($value) > 10000) {
                        $fail('Format susunan acara tidak valid atau terlalu panjang.');
                        return;
                    }

                    $lineCount = 0;
                    foreach (preg_split('/\r\n|\r|\n/', $value) as $line) {
                        if (trim($line) === '') {
                            continue;
                        }

                        $parts = array_map('trim', explode('|', $line));
                        if (count($parts) !== 3 || in_array('', $parts, true)) {
                            $fail('Setiap baris susunan acara harus berisi waktu | kegiatan | pengisi.');
                            return;
                        }

                        $lineCount++;
                    }

                    if ($lineCount === 0) {
                        $fail('Susunan acara wajib diisi minimal 1 baris.');
                    }
                },
            ];
            $rules['opsi_sponsor'] = 'required|string|in:bebas,pemberitahuan';
        }

        return $rules;
    }
}
