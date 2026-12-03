<?php

namespace App\Models;

use App\Enums\MessageStatus;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use LogsActivity;

    protected $fillable = ['name', 'email', 'message', 'status', 'read_at', 'ip_address', 'user_agent'];

    protected $attributes = ['status' => 'unread'];

    protected function casts(): array
    {
        return ['status' => MessageStatus::class, 'read_at' => 'datetime'];
    }

    public function activityLabel(): string
    {
        return 'pesan dari "'.$this->name.'"';
    }

    public function scopeUnread(Builder $query): void
    {
        $query->where('status', MessageStatus::Unread);
    }

    public function setStatus(MessageStatus $status): void
    {
        $this->update([
            'status' => $status,
            'read_at' => $status === MessageStatus::Unread ? null : ($this->read_at ?? now()),
        ]);
    }
}
