<?php

namespace App\Events;

use App\Models\Export;
use App\Services\Exports\ExportCatalog;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Tells the admin who asked for an export that it is ready (or failed).
 */
class ExportFinished implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Export $export) {}

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return $this->export->user_id ? [new PrivateChannel('App.Models.User.'.$this->export->user_id)] : [];
    }

    public function broadcastAs(): string
    {
        return 'export.finished';
    }

    public function broadcastWhen(): bool
    {
        return $this->export->user_id !== null;
    }

    /**
     * @return array{label: string, format: string, ready: bool, url: string|null}
     */
    public function broadcastWith(): array
    {
        return [
            'label' => ExportCatalog::DATASETS[$this->export->dataset]['label'] ?? $this->export->dataset,
            'format' => $this->export->format === 'pdf' ? 'PDF' : 'Excel',
            'ready' => $this->export->status === Export::STATUS_COMPLETED,
            'url' => $this->export->status === Export::STATUS_COMPLETED ? route('admin.exports.download', $this->export) : null,
        ];
    }
}
