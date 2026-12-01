<?php

namespace App\Imports;

use App\Enums\UserRole;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Impor siswa: semua-atau-tidak-sama-sekali.
 * Jika ada satu baris salah, tidak ada data yang disimpan dan semua kesalahan dilaporkan per baris.
 */
class SiswaImport implements ToCollection, WithHeadingRow
{
    public int $imported = 0;

    public function __construct(private readonly int $rayonId) {}

    public function collection(Collection $rows): void
    {
        $errors = [];
        $valid = [];
        $seenNis = [];
        $seenEmail = [];
        $rombels = Rombel::pluck('id', 'nama');

        foreach ($rows as $i => $row) {
            $line = $i + 2; // baris 1 = heading
            $data = [
                'nis' => isset($row['nis']) ? trim((string) $row['nis']) : null,
                'nama' => isset($row['nama']) ? trim((string) $row['nama']) : null,
                'email' => isset($row['email']) ? trim((string) $row['email']) : null,
                'rombel' => isset($row['rombel']) ? trim((string) $row['rombel']) : null,
                'angkatan' => $row['angkatan'] ?? null,
                'gender' => isset($row['gender']) ? strtoupper(trim((string) $row['gender'])) : null,
                'no_hp' => isset($row['no_hp']) ? trim((string) $row['no_hp']) : null,
                'no_hp_ortu' => isset($row['no_hp_ortu']) ? trim((string) $row['no_hp_ortu']) : null,
            ];

            if (collect($data)->filter(fn ($v) => $v !== null && $v !== '')->isEmpty()) {
                continue; // baris kosong
            }

            $validator = Validator::make($data, [
                'nis' => ['required', 'string', 'min:4', 'max:12', 'regex:/^[A-Za-z0-9._-]+$/', 'unique:users,username'],
                'nama' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'rombel' => ['required', 'exists:rombels,nama'],
                'angkatan' => ['required', 'integer', 'between:2015,'.(now()->year + 1)],
                'gender' => ['required', 'in:L,P'],
                'no_hp' => ['nullable', 'regex:/^[0-9+]{8,20}$/'],
                'no_hp_ortu' => ['nullable', 'regex:/^[0-9+]{8,20}$/'],
            ], [], [
                'nis' => 'NIS', 'nama' => 'Nama', 'email' => 'Email', 'rombel' => 'Rombel',
                'angkatan' => 'Angkatan', 'gender' => 'Gender', 'no_hp' => 'No. HP', 'no_hp_ortu' => 'No. HP Ortu',
            ]);

            foreach ($validator->errors()->all() as $msg) {
                $errors[] = "Baris {$line}: {$msg}";
            }

            if ($data['nis'] && isset($seenNis[$data['nis']])) {
                $errors[] = "Baris {$line}: NIS {$data['nis']} duplikat dengan baris {$seenNis[$data['nis']]}.";
            }
            if ($data['email'] && isset($seenEmail[$data['email']])) {
                $errors[] = "Baris {$line}: Email {$data['email']} duplikat dengan baris {$seenEmail[$data['email']]}.";
            }

            $seenNis[$data['nis']] = $line;
            $seenEmail[$data['email']] = $line;
            $valid[] = $data;
        }

        if (empty($valid) && empty($errors)) {
            $errors[] = 'File kosong atau format kolom tidak sesuai template.';
        }

        if ($errors) {
            throw ValidationException::withMessages(['file' => $errors]);
        }

        DB::transaction(function () use ($valid, $rombels) {
            foreach ($valid as $d) {
                User::create([
                    'rayon_id' => $this->rayonId,
                    'rombel_id' => $rombels[$d['rombel']],
                    'role' => UserRole::Siswa->value,
                    'username' => $d['nis'],
                    'nis' => $d['nis'],
                    'name' => $d['nama'],
                    'email' => $d['email'],
                    'password' => config('sukasari.default_password'),
                    'angkatan' => (int) $d['angkatan'],
                    'gender' => $d['gender'],
                    'phone' => $d['no_hp'] ?: null,
                    'parent_phone' => $d['no_hp_ortu'] ?: null,
                    'is_active' => true,
                ]);
                $this->imported++;
            }
        });
    }
}
