<?php

namespace App\Enums;

enum TaskStatus: string
{
    case PLANNED = 'planned';
    case IN_PROGRESS = 'in_progress';
    case DONE = 'done';

    /**
     * Получить все значения enum в виде массива
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Получить все случаи enum в виде массива [name => value]
     */
    public static function toArray(): array
    {
        return array_combine(
            array_map(fn($case) => $case->name, self::cases()),
            array_map(fn($case) => $case->value, self::cases())
        );
    }

    /**
     * Получить читаемое название статуса
     */
    public function label(): string
    {
        return match($this) {
            self::PLANNED => 'Planned',
            self::IN_PROGRESS => 'In Progress',
            self::DONE => 'Done',
        };
    }

    /**
     * Проверить, можно ли перейти к указанному статусу
     */
    public function canTransitionTo(TaskStatus $status): bool
    {
        return match($this) {
            self::PLANNED => in_array($status, [self::IN_PROGRESS, self::DONE]),
            self::IN_PROGRESS => $status === self::DONE,
            self::DONE => false,
        };
    }
}
