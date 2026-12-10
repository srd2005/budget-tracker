<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Category
{
    public const DEFAULTS = ['Food', 'Transport', 'Bills', 'Shopping', 'Health', 'Salary', 'Other'];

    public static function all(int $userId): array
    {
        $st = Database::pdo()->prepare('SELECT * FROM categories WHERE user_id = ? ORDER BY name');
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public static function find(int $id, int $userId): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM categories WHERE id = ? AND user_id = ?');
        $st->execute([$id, $userId]);
        return $st->fetch() ?: null;
    }

    public static function create(int $userId, string $name, ?float $limit): void
    {
        $st = Database::pdo()->prepare('INSERT INTO categories (user_id, name, monthly_limit) VALUES (?, ?, ?)');
        $st->execute([$userId, $name, $limit]);
    }

    public static function seedDefaults(int $userId): void
    {
        foreach (self::DEFAULTS as $name) {
            self::create($userId, $name, null);
        }
    }

    public static function updateLimit(int $id, int $userId, ?float $limit): void
    {
        $st = Database::pdo()->prepare('UPDATE categories SET monthly_limit = ? WHERE id = ? AND user_id = ?');
        $st->execute([$limit, $id, $userId]);
    }

    public static function delete(int $id, int $userId): void
    {
        $st = Database::pdo()->prepare('DELETE FROM categories WHERE id = ? AND user_id = ?');
        $st->execute([$id, $userId]);
    }
}
