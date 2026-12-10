<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(): void
    {
        $user = $this->requireAuth();
        $this->render('categories/index', ['title' => 'Categories', 'categories' => Category::all($user['id'])]);
    }

    public function store(): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();
        $name = trim((string)($_POST['name'] ?? ''));
        [$limit, $limitOk] = $this->parseLimit((string)($_POST['monthly_limit'] ?? ''));
        if ($name === '' || mb_strlen($name) > 50) {
            $this->flash('error', 'Category name is required (max 50 characters).');
        } elseif (!$limitOk) {
            $this->flash('error', 'Monthly limit must be a positive number.');
        } else {
            try {
                Category::create($user['id'], $name, $limit);
                $this->flash('success', 'Category added.');
            } catch (\PDOException $e) {
                $this->flash('error', 'You already have a category with that name.');
            }
        }
        $this->redirect('/categories');
    }

    public function update(string $id): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();
        Category::find((int)$id, $user['id']) ?? $this->notFound();
        [$limit, $limitOk] = $this->parseLimit((string)($_POST['monthly_limit'] ?? ''));
        if (!$limitOk) {
            $this->flash('error', 'Monthly limit must be a positive number.');
        } else {
            Category::updateLimit((int)$id, $user['id'], $limit);
            $this->flash('success', 'Limit updated.');
        }
        $this->redirect('/categories');
    }

    public function destroy(string $id): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();
        Category::find((int)$id, $user['id']) ?? $this->notFound();
        Category::delete((int)$id, $user['id']);
        $this->flash('success', 'Category deleted. Its transactions are kept as "Uncategorized".');
        $this->redirect('/categories');
    }

    /** @return array{0:?float,1:bool} [value, valid] — empty means "no limit". */
    private function parseLimit(string $raw): array
    {
        if (trim($raw) === '') {
            return [null, true];
        }
        if (!is_numeric($raw) || (float)$raw <= 0 || (float)$raw > 99999999.99) {
            return [null, false];
        }
        return [round((float)$raw, 2), true];
    }
}
