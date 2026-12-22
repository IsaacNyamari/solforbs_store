<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\File;

#[Fillable(['user_id', 'status', 'secret', 'from_commit', 'to_commit', 'started_at', 'finished_at'])]
#[Hidden(['secret'])]
class Deployment extends Model
{
    public const QUEUED = 'queued';

    public const RUNNING = 'running';

    public const SUCCEEDED = 'succeeded';

    public const FAILED = 'failed';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['started_at' => 'datetime', 'finished_at' => 'datetime'];
    }

    public function logPath(): string
    {
        return storage_path("logs/deployments/{$this->id}.log");
    }

    /**
     * The last part of the output, without loading a huge log.
     */
    public function logTail(int $bytes = 20000): string
    {
        if (! File::exists($this->logPath())) {
            return '';
        }

        $size = File::size($this->logPath());

        return mb_scrub((string) file_get_contents($this->logPath(), offset: max(0, $size - $bytes)));
    }

    public function isActive(): bool
    {
        return in_array($this->status, [self::QUEUED, self::RUNNING], true);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
