<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;


/**
 * @property int $id
 * @property string $name
 * @property string $description
 *
 * @method static Builder|Task create(array $attributes = [])
 */
class Task extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'status',
        'due_date',
        'assignee_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
            'status' => TaskStatus::class,
        ];
    }

    /**
     * Отношение с проектом
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Отношение с исполнителем
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * Настройка медиа коллекций
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('attachments')
            ->singleFile(); // или убрать для множественной загрузки
    }

    /**
     * Scope для фильтрации по статусу
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope для фильтрации по исполнителю
     */
    public function scopeAssignee($query, $assigneeId)
    {
        return $query->where('assignee_id', $assigneeId);
    }

    /**
     * Scope для фильтрации по дате завершения
     */
    public function scopeDueDate($query, $dueDate)
    {
        return $query->whereDate('due_date', $dueDate);
    }

    public function canChangeStatus(TaskStatus $newStatus): bool
    {
        return $this->status->canTransitionTo($newStatus);
    }
}
