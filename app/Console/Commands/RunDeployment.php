<?php

namespace App\Console\Commands;

use App\Models\Deployment;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Throwable;

#[Signature('deploy:run')]
#[Description('Run a deployment queued from the admin panel')]
class RunDeployment extends Command
{
    /** Longest a deployment may take, in seconds. */
    private const TIMEOUT = 1800;

    public function handle(): int
    {
        if (! config('deploy.enabled')) {
            return self::SUCCESS;
        }

        // A run that was killed (reboot, out of memory) must not block new ones.
        Deployment::query()
            ->where('status', Deployment::RUNNING)
            ->where('started_at', '<', now()->subSeconds(self::TIMEOUT + 300))
            ->update(['status' => Deployment::FAILED, 'finished_at' => now()]);

        if (Deployment::query()->where('status', Deployment::RUNNING)->exists()) {
            return self::SUCCESS;
        }

        $deployment = Deployment::query()->where('status', Deployment::QUEUED)->oldest('id')->first();

        // Claim it, so two schedulers cannot both run it.
        if ($deployment === null || ! Deployment::query()
            ->whereKey($deployment->id)
            ->where('status', Deployment::QUEUED)
            ->update(['status' => Deployment::RUNNING, 'started_at' => now(), 'from_commit' => $this->currentCommit()])) {
            return self::SUCCESS;
        }

        File::ensureDirectoryExists(dirname($deployment->logPath()));
        $succeeded = false;

        try {
            $succeeded = Process::path(base_path())
                ->timeout(self::TIMEOUT)
                ->env([
                    'APP_ENV' => app()->environment(),
                    'DEPLOY_SECRET' => $deployment->secret,
                    'DEPLOY_BRANCH' => (string) config('deploy.branch'),
                    'PHP_BIN' => PHP_BINARY,
                    'COMPOSER_BIN' => (string) config('deploy.composer'),
                    'NPM_BIN' => (string) config('deploy.npm'),
                ])
                ->run([(string) config('deploy.bash'), 'deploy.sh'], function (string $type, string $output) use ($deployment): void {
                    File::append($deployment->logPath(), $output);
                })
                ->successful();
        } catch (Throwable $e) {
            File::append($deployment->logPath(), PHP_EOL.$e->getMessage().PHP_EOL);
        }

        Deployment::query()->whereKey($deployment->id)->update([
            'status' => $succeeded ? Deployment::SUCCEEDED : Deployment::FAILED,
            'to_commit' => $this->currentCommit(),
            'finished_at' => now(),
        ]);

        return $succeeded ? self::SUCCESS : self::FAILURE;
    }

    private function currentCommit(): ?string
    {
        $result = Process::path(base_path())->run(['git', 'rev-parse', '--short', 'HEAD']);

        return $result->successful() ? trim($result->output()) : null;
    }
}
