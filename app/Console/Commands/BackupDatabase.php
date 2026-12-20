<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

/**
 * Sauvegarde compressée de la base (mysqldump ou pg_dump selon DB_CONNECTION), avec rétention.
 * Planifiée chaque nuit (routes/console.php). Le mot de passe passe par l'environnement du processus, jamais par la ligne de commande.
 */
class BackupDatabase extends Command
{
    protected $signature = 'app:backup {--keep=14 : nombre de sauvegardes conservées}';

    protected $description = 'Sauvegarde la base de données (MySQL/MariaDB ou PostgreSQL) dans storage/app/private/backups';

    public function handle(): int
    {
        $conn = config('database.default');
        $cfg = config("database.connections.$conn");
        $disk = Storage::disk('local');
        $disk->makeDirectory('backups');
        $file = sprintf('backups/%s-%s.sql.gz', $cfg['database'] ?? $conn, now()->format('Ymd-His'));
        $target = $disk->path($file);

        $command = match ($cfg['driver']) {
            'mysql', 'mariadb' => [
                ['mysqldump', '--single-transaction', '--no-tablespaces', '-h', $cfg['host'], '-P', (string) $cfg['port'], '-u', $cfg['username'], $cfg['database']],
                ['MYSQL_PWD' => (string) $cfg['password']],
            ],
            'pgsql' => [
                ['pg_dump', '--no-owner', '--no-privileges', '-h', $cfg['host'], '-p', (string) $cfg['port'], '-U', $cfg['username'], $cfg['database']],
                ['PGPASSWORD' => (string) $cfg['password'], 'PGSSLMODE' => (string) ($cfg['sslmode'] ?? 'prefer')],
            ],
            default => null,
        };

        if (! $command) {
            $this->error("Pilote « {$cfg['driver']} » non pris en charge (SQLite : copier le fichier database.sqlite).");

            return self::FAILURE;
        }

        [$args, $env] = $command;
        $result = Process::env($env)->timeout(600)->run($args);

        if ($result->failed()) {
            $this->error('Échec de la sauvegarde : '.trim($result->errorOutput()));

            return self::FAILURE;
        }

        file_put_contents($target, gzencode($result->output(), 6));
        $this->info("Sauvegarde créée : storage/app/private/{$file}");

        // Rétention : on ne garde que les N plus récentes.
        $old = collect($disk->files('backups'))->sortDesc()->slice((int) $this->option('keep'));
        $old->each(fn ($f) => $disk->delete($f));
        if ($old->isNotEmpty()) {
            $this->line($old->count().' ancienne(s) sauvegarde(s) supprimée(s).');
        }

        return self::SUCCESS;
    }
}
