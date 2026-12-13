<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\M_Pengelola;
use App\Models\M_DokumenKewenangan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\UniqueConstraintViolationException;
use Symfony\Component\HttpFoundation\File\File;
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

    $passwordTersimpan = $request->session()->has('registrasi_pengelola.password_terenkripsi');
    $data = $request->validate([
        'password' => [
            $passwordTersimpan ? 'nullable' : 'required',
            'required_with:password_confirmation', 'string', 'min:8', 'max:72', 'confirmed',
            function ($attribute, $value, $fail) {
                if (is_string($value) && strlen($value) > 72) {
                    $fail('Password maksimal 72 byte.');
                }
            },
        ],
        'password_confirmation' => 'required_with:password|nullable|string',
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

    $password = $data['password'] ?? null;
    unset($data['password'], $data['password_confirmation']);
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

    if ($password !== null) {
        $request->session()->put(
            'registrasi_pengelola.password_terenkripsi',
            Crypt::encryptString($password)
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

    // Membaca password sementara tanpa mengirimkannya ke view.
    private function passwordSementara(Request $request): string
    {
        $terenkripsi = $request->session()->get('registrasi_pengelola.password_terenkripsi');
        if (!is_string($terenkripsi)) {
            throw ValidationException::withMessages(['password' => 'Silakan isi password kembali.']);
        }
        try {
            return Crypt::decryptString($terenkripsi);
        } catch (DecryptException $e) {
            $request->session()->forget('registrasi_pengelola.password_terenkripsi');
            throw ValidationException::withMessages(['password' => 'Silakan isi password kembali.']);
        }
    }

    public function validasiAkhir(Request $request): void
    {
        $request->validate([
            'persetujuan_1' => 'required|accepted',
            'persetujuan_2' => 'required|accepted',
            'persetujuan_3' => 'required|accepted',
        ]);

        $dataPribadi = $request->session()->get('registrasi_pengelola.tahap1', []);
        $dataDokumen = $request->session()->get('registrasi_pengelola.tahap2', []);
        $disk = Storage::disk('local');
        $berkas = function ($path) use ($disk) {
            return is_string($path) && $disk->exists($path)
                ? new File($disk->path($path)) : null;
        };

        Validator::make(array_merge($dataPribadi, [
            'password' => $this->passwordSementara($request),
            'foto_profil' => $berkas($dataPribadi['foto_profil'] ?? null),
        ]), [
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'password' => 'required|string|min:8|max:72',
            'no_wa_utama' => 'required|regex:/^[0-9]{10,15}$/',
            'no_kontak_alternatif' => 'required|regex:/^[0-9]{10,15}$/|different:no_wa_utama',
            'alamat_domisili' => 'required|string|max:1000',
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ])->validate();

        Validator::make([
            'foto_ktp' => $berkas($dataDokumen['foto_ktp'] ?? null),
            'surat_kewenangan' => $berkas($dataDokumen['surat_kewenangan'] ?? null),
        ], [
            'foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:3072',
            'surat_kewenangan' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ])->validate();
    }

    public function hashPassword(string $password): string
    {
        return Hash::make($password);
    }

    // Memproses pendaftaran pengelola
    public function prosesPendaftaran(Request $request)
    {
        try {
            $this->validasiAkhir($request);
        } catch (ValidationException $e) {
            $fields = array_keys($e->errors());
            $tahap = count(array_intersect($fields, ['persetujuan_1', 'persetujuan_2', 'persetujuan_3'])) ? 3
                : (count(array_intersect($fields, ['foto_ktp', 'surat_kewenangan'])) ? 2 : 1);
            return redirect()->route('register.pengelola', ['tahap' => $tahap])->withErrors($e->errors());
        }

        $dataPribadi = $request->session()->get('registrasi_pengelola.tahap1');
        $dataDokumen = $request->session()->get('registrasi_pengelola.tahap2');

        if (M_Pengelola::periksaEmailTerdaftar($dataPribadi['email']) ||
            User::where('email', $dataPribadi['email'])->exists()) {
            return redirect()->route('register.pengelola', ['tahap' => 1])
                ->withErrors(['email' => 'Email sudah terdaftar.']);
        }

        $transaksiDimulai = false;
        try {
            $this->mulaiTransaksi();
            $transaksiDimulai = true;
            $password = $this->hashPassword($this->passwordSementara($request));
            $pengelola = M_Pengelola::simpanPengelola([
                'nama_lengkap' => $dataPribadi['nama_lengkap'],
                'email' => $dataPribadi['email'],
                'password' => $password,
                'no_wa_utama' => $dataPribadi['no_wa_utama'],
                'no_kontak_alternatif' => $dataPribadi['no_kontak_alternatif'],
                'alamat_domisili' => $dataPribadi['alamat_domisili'],
                'foto_profil' => $dataPribadi['foto_profil'],
                'persetujuan_ketentuan' => true,
                'waktu_persetujuan' => now(),
                'status_akun' => 'approved',
            ]);

            M_DokumenKewenangan::simpanDokumen([
                'id_pengelola' => $pengelola->id_pengelola,
                'foto_ktp' => $dataDokumen['foto_ktp'],
                'surat_kewenangan' => $dataDokumen['surat_kewenangan'],
                'diunggah_pada' => now(),
            ]);

            $this->commitTransaksi();
            $transaksiDimulai = false;
        } catch (\Throwable $e) {
            if ($transaksiDimulai) {
                $this->rollbackTransaksi();
            }
            if ($e instanceof UniqueConstraintViolationException &&
                M_Pengelola::periksaEmailTerdaftar($dataPribadi['email'])) {
                return redirect()->route('register.pengelola', ['tahap' => 1])
                    ->withErrors(['email' => 'Email sudah terdaftar.']);
            }
            // Berkas draft dipertahankan agar pengiriman dapat diulang (E7).
            report($e);
            return redirect()->route('register.pengelola', ['tahap' => 3])
                ->withErrors(['registrasi' => 'Pendaftaran gagal. Silakan coba kembali.']);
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

    // Memproses registrasi pengelola melalui REST API mobile
    public function prosesPendaftaranApi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|max:150',

            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (is_string($value) && strlen($value) > 72) {
                        $fail('Password maksimal 72 byte.');
                    }
                },
            ],

            'password_confirmation' => 'required|string',

            'no_wa_utama' => [
                'required',
                'regex:/^[0-9]{10,15}$/',
            ],

            'no_kontak_alternatif' => [
                'required',
                'regex:/^[0-9]{10,15}$/',
                'different:no_wa_utama',
            ],

            'alamat_domisili' => 'required|string|max:1000',

            'foto_profil' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'foto_ktp' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:3072',
            ],

            'surat_kewenangan' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'persetujuan_1' => 'required|accepted',
            'persetujuan_2' => 'required|accepted',
            'persetujuan_3' => 'required|accepted',

        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'no_kontak_alternatif.different' => 'Nomor kontak alternatif harus berbeda.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 2 MB.',
            'foto_ktp.max' => 'Ukuran foto KTP maksimal 3 MB.',
            'surat_kewenangan.max' => 'Ukuran surat kewenangan maksimal 5 MB.',
        ]);

        // Memeriksa hasil validasi
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data pendaftaran tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $data['email'] = strtolower(trim($data['email']));

        // Respons apabila email sudah terdaftar
        $emailDuplikat = fn () => response()->json([
            'message' => 'Email sudah terdaftar.',
            'errors' => [
                'email' => ['Email sudah terdaftar.'],
            ],
        ], 422);

        // Memeriksa email pada akun pengelola dan pengguna
        if (
            M_Pengelola::periksaEmailTerdaftar($data['email']) ||
            User::where('email', $data['email'])->exists()
        ) {
            return $emailDuplikat();
        }

        $berkasBaru = [];
        $transaksiDimulai = false;

        try {

            // Memulai transaksi database
            $this->mulaiTransaksi();

            $transaksiDimulai = true;

            // Melakukan hashing password
            $password = $this->hashPassword($data['password']);

            // Menyimpan seluruh berkas pengelola
            foreach (
                ['foto_profil', 'foto_ktp', 'surat_kewenangan']
                as $atribut
            ) {
                $folder = $atribut === 'foto_ktp'
                    ? 'ktp'
                    : $atribut;

                $path = $request->file($atribut)->store(
                    'pengelola/' . $folder,
                    'local'
                );

                if (!$path) {
                    throw new \RuntimeException(
                        'Berkas gagal disimpan.'
                    );
                }

                $berkasBaru[$atribut] = $path;
            }

            // Menyimpan data pengelola
            $pengelola = M_Pengelola::simpanPengelola([
                'nama_lengkap' => $data['nama_lengkap'],
                'email' => $data['email'],
                'password' => $password,
                'no_wa_utama' => $data['no_wa_utama'],
                'no_kontak_alternatif' => $data['no_kontak_alternatif'],
                'alamat_domisili' => $data['alamat_domisili'],
                'foto_profil' => $berkasBaru['foto_profil'],
                'persetujuan_ketentuan' => true,
                'waktu_persetujuan' => now(),
                'status_akun' => 'approved',
            ]);

            // Menyimpan dokumen kewenangan
            M_DokumenKewenangan::simpanDokumen([
                'id_pengelola' => $pengelola->id_pengelola,
                'foto_ktp' => $berkasBaru['foto_ktp'],
                'surat_kewenangan' => $berkasBaru['surat_kewenangan'],
                'diunggah_pada' => now(),
            ]);

            // Menyelesaikan transaksi database
            $this->commitTransaksi();

            $transaksiDimulai = false;

        } catch (\Throwable $e) {

            // Membatalkan transaksi jika terjadi kegagalan
            if ($transaksiDimulai) {
                $this->rollbackTransaksi();
            }

            // Menghapus berkas yang gagal didaftarkan
            Storage::disk('local')->delete(
                array_values($berkasBaru)
            );

            if (
                $e instanceof UniqueConstraintViolationException &&
                M_Pengelola::periksaEmailTerdaftar($data['email'])
            ) {
                return $emailDuplikat();
            }

            report($e);

            return response()->json([
                'message' => 'Pendaftaran gagal. Silakan coba kembali.',
            ], 500);
        }

        // Mengembalikan respons registrasi berhasil
        return response()->json([
            'message' => 'Registrasi berhasil. Silakan login.',
            'data' => [
                'id_pengelola' => $pengelola->id_pengelola,
                'status_akun' => $pengelola->status_akun,
            ],
        ], 201);
    }
}