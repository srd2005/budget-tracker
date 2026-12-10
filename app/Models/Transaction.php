<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Transaction
{
    /** Filters: month (YYYY-MM), type, category_id */
    public static function list(int $userId, array $f = []): array
    {
        [$where, $args] = self::where($userId, $f);
        $sql = "SELECT t.*, c.name AS category_name
                FROM transactions t LEFT JOIN categories c ON c.id = t.category_id
                WHERE $where ORDER BY t.tx_date DESC, t.id DESC LIMIT 500";
        $st = Database::pdo()->prepare($sql);
        $st->execute($args);
        return $st->fetchAll();
    }

    public static function find(int $id, int $userId): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM transactions WHERE id = ? AND user_id = ?');
        $st->execute([$id, $userId]);
        return $st->fetch() ?: null;
    }

    public static function create(int $userId, array $d): void
    {
        $st = Database::pdo()->prepare(
            'INSERT INTO transactions (user_id, category_id, type, amount, tx_date, note) VALUES (?,?,?,?,?,?)'
        );
        $st->execute([$userId, $d['category_id'], $d['type'], $d['amount'], $d['tx_date'], $d['note']]);
    }

    public static function update(int $id, int $userId, array $d): void
    {
        $st = Database::pdo()->prepare(
            'UPDATE transactions SET category_id=?, type=?, amount=?, tx_date=?, note=? WHERE id=? AND user_id=?'
        );
        $st->execute([$d['category_id'], $d['type'], $d['amount'], $d['tx_date'], $d['note'], $id, $userId]);
    }

    public static function delete(int $id, int $userId): void
    {
        $st = Database::pdo()->prepare('DELETE FROM transactions WHERE id = ? AND user_id = ?');
        $st->execute([$id, $userId]);
    }

    /** @return array{income:float,expense:float} */
    public static function totals(int $userId, string $month): array
    {
        $st = Database::pdo()->prepare(
            "SELECT type, SUM(amount) s FROM transactions
             WHERE user_id = ? AND DATE_FORMAT(tx_date, '%Y-%m') = ? GROUP BY type"
        );
        $st->execute([$userId, $month]);
        $out = ['income' => 0.0, 'expense' => 0.0];
        foreach ($st->fetchAll() as $r) {
            $out[$r['type']] = (float)$r['s'];
        }
        return $out;
    }

    /** Expenses per category for a month, with the category's limit. */
    public static function expensesByCategory(int $userId, string $month): array
    {
        $st = Database::pdo()->prepare(
            "SELECT c.id, c.name, c.monthly_limit, COALESCE(SUM(t.amount),0) AS spent
             FROM categories c
             LEFT JOIN transactions t ON t.category_id = c.id AND t.type = 'expense'
                  AND DATE_FORMAT(t.tx_date, '%Y-%m') = ?
             WHERE c.user_id = ?
             GROUP BY c.id, c.name, c.monthly_limit
             HAVING spent > 0 OR c.monthly_limit IS NOT NULL
             ORDER BY spent DESC"
        );
        $st->execute([$month, $userId]);
        return $st->fetchAll();
    }

    private static function where(int $userId, array $f): array
    {
        $where = ['t.user_id = ?'];
        $args = [$userId];
        if (!empty($f['month'])) {
            $where[] = "DATE_FORMAT(t.tx_date, '%Y-%m') = ?";
            $args[] = $f['month'];
        }
        if (!empty($f['type'])) {
            $where[] = 't.type = ?';
            $args[] = $f['type'];
        }
        if (!empty($f['category_id'])) {
            $where[] = 't.category_id = ?';
            $args[] = (int)$f['category_id'];
        }
        return [implode(' AND ', $where), $args];
    }
}
