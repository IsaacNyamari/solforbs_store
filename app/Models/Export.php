<?php

namespace App\Models;

use Database\Factories\ExportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * A PDF or Excel file an admin asked for. Generated on the queue (large
 * catalogues take too long for a web request), stored privately and
 * downloadable only by admins. Files are pruned after a while.
 *
 * @property array<string, string>|null $options
 */
#[Fillable(['user_id', 'dataset', 'format', 'options', 'status', 'file_path', 'file_name', 'row_count', 'error', 'completed_at'])]
class Export extends Model
{
    /** @use HasFactory<ExportFactory> */
    use HasFactory, Prunable;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    public const FORMAT_PDF = 'pdf';

    public const FORMAT_EXCEL = 'xlsx';

    public const DISK = 'local';

    public const KEEP_DAYS = 14;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'options' => 'array',
            'completed_at' => 'datetime',
            'row_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Export $export): void {
            if ($export->file_path) {
                Storage::disk(self::DISK)->delete($export->file_path);
            }
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isFinished(): bool
    {
        return in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_FAILED], true);
    }

    public function isDownloadable(): bool
    {
        return $this->status === self::STATUS_COMPLETED && $this->file_path !== null && Storage::disk(self::DISK)->exists($this->file_path);
    }

    /**
     * Old exports are removed with their files (model:prune runs daily); deleting each model removes its file.
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subDays(self::KEEP_DAYS));
    }
}
