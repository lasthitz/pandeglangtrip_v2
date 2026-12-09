<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\M_Pengelola;
use App\Models\M_DokumenKewenangan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RegistrasiPengelolaController extends Controller
{
    // Menampilkan halaman registrasi
  public function index(Request $request)
{
    $tahap = (int) $request->query('tahap', 1);

    $dataPribadi = $request->session()->get(
        'registrasi_pengelola.tahap1',
        []
    );

    $dataDokumen = $request->session()->get(
        'registrasi_pengelola.tahap2',
        []
    );

    if (!in_array($tahap, [1, 2, 3])) {
        $tahap = 1;
    }

    if ($tahap >= 2 && empty($dataPribadi)) {
        $tahap = 1;
    }

    if ($tahap == 3 && empty($dataDokumen)) {
        $tahap = 2;
    }

    return view('auth::RegistrasiPengelola', [
        'tahap' => $tahap,
        'dataPribadi' => $dataPribadi,
        'dataDokumen' => $dataDokumen,
    ]);
}

public function validasiTahap1(Request $request)
{
    $fotoLama = $request->session()->get(
        'registrasi_pengelola.tahap1.foto_profil'
    );

    $fotoTersedia = $fotoLama &&
        Storage::disk('local')->exists($fotoLama);

    $data = $request->validate([
        'nama_lengkap' => 'required|string|max:150',
        'email' => 'required|email|max:150',
        'no_wa_utama' => 'required|regex:/^[0-9]{10,15}$/',
        'no_kontak_alternatif' => [
            'required',
            'regex:/^[0-9]{10,15}$/',
            'different:no_wa_utama',
        ],
        'alamat_domisili' => 'required|string|max:1000',

        'foto_profil' => [
            $fotoTersedia ? 'nullable' : 'required',
            'image',
            'mimes:jpg,jpeg,png',
            'max:2048',
        ],
    ]);

    $data['email'] = strtolower(trim($data['email']));

    if (
        M_Pengelola::periksaEmailTerdaftar($data['email']) ||
        User::where('email', $data['email'])->exists()
    ) {
        throw ValidationException::withMessages([
            'email' => 'Email sudah terdaftar.',
        ]);
    }

    if ($request->hasFile('foto_profil')) {

        $fotoBaru = $request
            ->file('foto_profil')
            ->store('pengelola/foto_profil', 'local');

        if (!$fotoBaru) {
            throw ValidationException::withMessages([
                'foto_profil' => 'Foto gagal disimpan.',
            ]);
        }

        $data['foto_profil'] = $fotoBaru;

        $data['nama_file_foto'] = $request
            ->file('foto_profil')
            ->getClientOriginalName();

    } else {

        $data['foto_profil'] = $fotoLama;

        $data['nama_file_foto'] = $request->session()->get(
            'registrasi_pengelola.tahap1.nama_file_foto',
            'Foto profil'
        );
    }

    $request->session()->put(
        'registrasi_pengelola.tahap1',
        $data
    );

    if (
        $request->hasFile('foto_profil') &&
        $fotoLama &&
        $fotoLama !== $data['foto_profil']
    ) {
        Storage::disk('local')->delete($fotoLama);
    }

    return redirect()->route('register.pengelola', [
        'tahap' => 2,
    ]);
}    

    // Validasi dokumen kewenangan
  public function validasiTahap2(Request $request)
{
    if (!$request->session()->has('registrasi_pengelola.tahap1')) {
        return redirect()->route('register.pengelola');
    }

    $dokumenLama = $request->session()->get(
        'registrasi_pengelola.tahap2',
        []
    );

    $ktpTersedia = !empty($dokumenLama['foto_ktp'])
        && Storage::disk('local')->exists($dokumenLama['foto_ktp']);

    $suratTersedia = !empty($dokumenLama['surat_kewenangan'])
        && Storage::disk('local')->exists($dokumenLama['surat_kewenangan']);

    $request->validate([
        'foto_ktp' => [
            $ktpTersedia ? 'nullable' : 'required',
            'image',
            'mimes:jpg,jpeg,png',
            'max:3072',
        ],

        'surat_kewenangan' => [
            $suratTersedia ? 'nullable' : 'required',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ],
    ], [
        'foto_ktp.required' => 'Foto KTP wajib diunggah.',
        'foto_ktp.image' => 'Foto KTP harus berupa gambar.',
        'foto_ktp.mimes' => 'Foto KTP harus berformat JPG atau PNG.',
        'foto_ktp.max' => 'Ukuran foto KTP maksimal 3 MB.',

        'surat_kewenangan.required' => 'Surat kewenangan wajib diunggah.',
        'surat_kewenangan.mimes' => 'Surat kewenangan harus berformat PDF, JPG, atau PNG.',
        'surat_kewenangan.max' => 'Ukuran surat kewenangan maksimal 5 MB.',
    ]);

    $data = $dokumenLama;
    $berkasBaru = [];

    try {

        if ($request->hasFile('foto_ktp')) {

            $ktpBaru = $request->file('foto_ktp')
                ->store('pengelola/ktp', 'local');

            if (!$ktpBaru) {
                throw new \RuntimeException('Foto KTP gagal disimpan.');
            }

            $berkasBaru[] = $ktpBaru;

            $data['foto_ktp'] = $ktpBaru;

            $data['nama_file_ktp'] = $request
                ->file('foto_ktp')
                ->getClientOriginalName();
        }

        if ($request->hasFile('surat_kewenangan')) {

            $suratBaru = $request->file('surat_kewenangan')
                ->store('pengelola/surat_kewenangan', 'local');

            if (!$suratBaru) {
                throw new \RuntimeException('Surat kewenangan gagal disimpan.');
            }

            $berkasBaru[] = $suratBaru;

            $data['surat_kewenangan'] = $suratBaru;

            $data['nama_file_surat'] = $request
                ->file('surat_kewenangan')
                ->getClientOriginalName();
        }

        $request->session()->put(
            'registrasi_pengelola.tahap2',
            $data
        );

    } catch (\Throwable $e) {

        foreach ($berkasBaru as $berkas) {
            Storage::disk('local')->delete($berkas);
        }

        report($e);

        return back()->withErrors([
            'dokumen' => 'Dokumen gagal disimpan. Silakan coba kembali.',
        ]);
    }

    // Hapus dokumen lama hanya jika berhasil diganti
    foreach (['foto_ktp', 'surat_kewenangan'] as $atribut) {

        if (
            !empty($dokumenLama[$atribut]) &&
            $dokumenLama[$atribut] !== $data[$atribut]
        ) {
            Storage::disk('local')->delete($dokumenLama[$atribut]);
        }
    }

    return redirect()->route('register.pengelola', [
        'tahap' => 3,
    ]);
}

    // Validasi akhir pendaftaran
    public function validasiAkhir(Request $request): void
    {
        $request->validate([
            'persetujuan_1' => 'required|accepted',
            'persetujuan_2' => 'required|accepted',
            'persetujuan_3' => 'required|accepted',
        ]);

        $dataPribadi = $request->session()->get(
            'registrasi_pengelola.tahap1'
        );

        $dataDokumen = $request->session()->get(
            'registrasi_pengelola.tahap2'
        );

        if (!$dataPribadi || !$dataDokumen) {
            throw ValidationException::withMessages([
                'registrasi' => 'Data pendaftaran belum lengkap.',
            ]);
        }

        if (
            M_Pengelola::periksaEmailTerdaftar($dataPribadi['email']) ||
            User::where('email', $dataPribadi['email'])->exists()
        ) {
            throw ValidationException::withMessages([
                'email' => 'Email sudah terdaftar.',
            ]);
        }

        $berkas = [
            $dataPribadi['foto_profil'],
            $dataDokumen['foto_ktp'],
            $dataDokumen['surat_kewenangan'],
        ];

        foreach ($berkas as $file) {
            if (!Storage::disk('local')->exists($file)) {
                throw ValidationException::withMessages([
                    'dokumen' => 'Berkas tidak ditemukan. Silakan unggah kembali.',
                ]);
            }
        }
    }

    // Memproses pendaftaran pengelola
    public function prosesPendaftaran(Request $request)
    {
        $this->validasiAkhir($request);

        $dataPribadi = $request->session()->get(
            'registrasi_pengelola.tahap1'
        );

        $dataDokumen = $request->session()->get(
            'registrasi_pengelola.tahap2'
        );

        $this->mulaiTransaksi();

        try {
            $pengelola = M_Pengelola::simpanPengelola([
                'nama_lengkap' => $dataPribadi['nama_lengkap'],
                'email' => $dataPribadi['email'],
                'no_wa_utama' => $dataPribadi['no_wa_utama'],
                'no_kontak_alternatif' => $dataPribadi['no_kontak_alternatif'],
                'alamat_domisili' => $dataPribadi['alamat_domisili'],
                'foto_profil' => $dataPribadi['foto_profil'],
                'persetujuan_ketentuan' => true,
                'waktu_persetujuan' => now(),
                'status_akun' => 'Aktif',
            ]);

            M_DokumenKewenangan::simpanDokumen([
                'id_pengelola' => $pengelola->id_pengelola,
                'foto_ktp' => $dataDokumen['foto_ktp'],
                'surat_kewenangan' => $dataDokumen['surat_kewenangan'],
                'diunggah_pada' => now(),
            ]);

            $this->commitTransaksi();

        } catch (\Throwable $e) {
            $this->rollbackTransaksi();

            report($e);

            return back()->withErrors([
                'registrasi' => 'Pendaftaran gagal. Silakan coba kembali.',
            ]);
        }

        $request->session()->forget('registrasi_pengelola');

        return view('auth::RegistrasiPengelola', [
        'tahap' => 4,
        'pengelola' => $pengelola,
    ]);
    }

    // Memulai transaksi database
    public function mulaiTransaksi(): void
    {
        DB::beginTransaction();
    }

    // Menyelesaikan transaksi database
    public function commitTransaksi(): void
    {
        DB::commit();
    }

    // Membatalkan transaksi database
    public function rollbackTransaksi(): void
    {
        DB::rollBack();
    }
}