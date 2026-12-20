<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateAdminCommand extends Command
{
    protected $signature = 'desa:buat-admin
                            {--name= : Nama lengkap pengelola}
                            {--email= : Alamat email aktif}
                            {--password= : Kata sandi kuat (min. 12 karakter, huruf besar, kecil, angka, simbol)}
                            {--role= : Peran akun (admin atau editor)}';

    protected $description = 'Membuat akun pengelola panel admin desa (admin/editor) dengan kata sandi kuat';

    public function handle(): int
    {
        $this->info('=== Pembuatan Akun Pengelola Website Desa ===');

        $name = $this->option('name') ?: $this->ask('Nama lengkap');
        $email = $this->option('email') ?: $this->ask('Alamat email');

        $role = $this->option('role');
        if (blank($role)) {
            $role = $this->choice(
                'Pilih peran pengelola',
                [
                    User::ROLE_ADMIN => 'Administrator (akses penuh semua menu & manajemen akun)',
                    User::ROLE_EDITOR => 'Editor (kelola berita, UMKM, potensi, & galeri)',
                ],
                User::ROLE_ADMIN
            );
        }

        $password = $this->option('password');
        if (blank($password)) {
            $this->line('Ketentuan kata sandi: minimal 12 karakter, wajib memuat huruf besar, huruf kecil, angka, dan simbol.');
            $password = $this->secret('Kata sandi');
            $passwordConfirmation = $this->secret('Konfirmasi kata sandi');

            if ($password !== $passwordConfirmation) {
                $this->error('Konfirmasi kata sandi tidak cocok.');

                return self::FAILURE;
            }
        }

        $validator = Validator::make(
            [
                'name' => trim((string) $name),
                'email' => strtolower(trim((string) $email)),
                'role' => trim((string) $role),
                'password' => (string) $password,
            ],
            [
                'name' => ['required', 'string', 'min:3', 'max:100'],
                'email' => ['required', 'email:rfc', 'max:150', 'unique:users,email'],
                'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_EDITOR])],
                'password' => [
                    'required',
                    'string',
                    Password::min(12)
                        ->letters()
                        ->mixedCase()
                        ->numbers()
                        ->symbols(),
                ],
            ],
            [
                'name.required' => 'Nama wajib diisi.',
                'name.min' => 'Nama minimal 3 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar di sistem.',
                'role.in' => 'Peran harus bernilai admin atau editor.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal 12 karakter.',
                'password.mixed' => 'Kata sandi harus mengandung huruf besar dan huruf kecil.',
                'password.numbers' => 'Kata sandi harus mengandung minimal satu angka.',
                'password.symbols' => 'Kata sandi harus mengandung minimal satu simbol (contoh: !@#$%).',
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error('- ' . $error);
            }

            return self::FAILURE;
        }

        $validated = $validator->validated();

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
        ]);

        $this->newLine();
        $this->info('Akun pengelola berhasil dibuat!');
        $this->table(
            ['ID', 'Nama', 'Email', 'Peran'],
            [[$user->id, $user->name, $user->email, $user->roleLabel()]]
        );

        return self::SUCCESS;
    }
}
