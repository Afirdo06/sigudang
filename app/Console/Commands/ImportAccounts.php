<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportAccounts extends Command
{
    protected $signature = 'gudang:impor-akun {file : Dump MySQL database SSO (.sql atau .sql.gz)}';

    protected $description = 'Impor akun bagian gudang dari dump database SSO';

    public function handle(): int
    {
        $file = $this->argument('file');

        if (! is_file($file)) {
            $this->error("File tidak ditemukan: {$file}");

            return self::FAILURE;
        }

        $accounts = [];

        foreach ($this->users(implode('', gzfile($file))) as $row) {
            // Hanya departemen Logistic yang diimpor, sebagai staf.
            $role = strcasecmp(trim((string) $row['department']), 'Logistic') === 0 ? 'staf' : null;

            if ($role) {
                $accounts[$row['email']] = $row + ['role' => $role];
            }
        }

        if (! $accounts) {
            $this->error('Tidak ada akun yang cocok di file ini. Tidak ada yang diubah.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($accounts) {
            foreach ($accounts as $email => $row) {
                // Query builder dipakai supaya hash password disalin apa adanya
                $data = [
                    'name' => $row['name'],
                    'password' => $row['password'],
                    'department' => $row['department'],
                    'title' => $row['title'],
                    'updated_at' => now(),
                ];

                if (DB::table('users')->where('email', $email)->exists()) {
                    // Role dan status yang sudah diatur admin tidak ditimpa
                    DB::table('users')->where('email', $email)->update($data);
                } else {
                    DB::table('users')->insert($data + [
                        'email' => $email, 'role' => $row['role'], 'is_active' => true, 'created_at' => now(),
                    ]);
                }
            }

            // Akun impor yang sudah tidak memenuhi syarat dinonaktifkan
            // Role yang sudah diatur admin (manajer/admin) tidak ikut dinonaktifkan
            User::where('role', 'staf')
                ->whereNotNull('department')
                ->whereNotIn('email', array_keys($accounts))
                ->update(['is_active' => false]);
        });

        $this->info(count($accounts).' akun diimpor atau diperbarui.');

        return self::SUCCESS;
    }

    /** Baca isi tabel users dari teks dump. */
    private function users(string $sql): array
    {
        if (! preg_match('/CREATE TABLE `users` \((.*?)\n\) ENGINE/s', $sql, $table)) {
            return [];
        }

        preg_match_all('/^\s*`(\w+)`/m', $table[1], $columns);
        preg_match_all('/INSERT INTO `users` VALUES\s*((?:\'(?:[^\'\\\\]++|\\\\.|\'\')*+\'|[^\';]++)*+);/s', $sql, $inserts);

        $rows = [];

        foreach ($inserts[1] as $values) {
            preg_match_all('/\'(?:[^\'\\\\]++|\\\\.|\'\')*+\'|[()]|[^\'(),\s]++/s', $values, $tokens);
            $row = null;

            foreach ($tokens[0] as $token) {
                if ($token === '(') {
                    $row = [];
                } elseif ($token === ')') {
                    $rows[] = array_combine($columns[1], $row);
                } elseif ($token === 'NULL') {
                    $row[] = null;
                } elseif ($token[0] === "'") {
                    $row[] = stripslashes(str_replace("''", "'", substr($token, 1, -1)));
                } else {
                    $row[] = $token;
                }
            }
        }

        return $rows;
    }
}
