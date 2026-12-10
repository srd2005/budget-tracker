<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index(): void
    {
        $user = $this->requireAuth();
        $month = $_GET['month'] ?? date('Y-m');
        $type = $_GET['type'] ?? '';
        $cat = $_GET['category_id'] ?? '';
        if ($month !== '' && !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = date('Y-m');
        }
        if (!in_array($type, ['', 'income', 'expense'], true)) {
            $type = '';
        }
        $this->render('transactions/index', [
            'title'        => 'Transactions',
            'transactions' => Transaction::list($user['id'], ['month' => $month, 'type' => $type, 'category_id' => $cat]),
            'categories'   => Category::all($user['id']),
            'month' => $month, 'type' => $type, 'cat' => $cat,
        ]);
    }

    public function create(): void
    {
        $user = $this->requireAuth();
        $this->render('transactions/form', [
            'title' => 'Add transaction', 'tx' => null,
            'categories' => Category::all($user['id']),
        ]);
    }

    public function store(): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();
        [$data, $errors] = $this->validated($user['id']);
        if ($errors) {
            $this->fail($errors, '/transactions/create');
        }
        Transaction::create($user['id'], $data);
        $this->flash('success', 'Transaction added.');
        $this->redirect('/transactions?month=' . substr($data['tx_date'], 0, 7));
    }

    public function edit(string $id): void
    {
        $user = $this->requireAuth();
        $tx = Transaction::find((int)$id, $user['id']) ?? $this->notFound();
        $this->render('transactions/form', [
            'title' => 'Edit transaction', 'tx' => $tx,
            'categories' => Category::all($user['id']),
        ]);
    }

    public function update(string $id): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();
        Transaction::find((int)$id, $user['id']) ?? $this->notFound();
        [$data, $errors] = $this->validated($user['id']);
        if ($errors) {
            $this->fail($errors, "/transactions/$id/edit");
        }
        Transaction::update((int)$id, $user['id'], $data);
        $this->flash('success', 'Transaction updated.');
        $this->redirect('/transactions?month=' . substr($data['tx_date'], 0, 7));
    }

    public function destroy(string $id): void
    {
        $user = $this->requireAuth();
        $this->verifyCsrf();
        Transaction::find((int)$id, $user['id']) ?? $this->notFound();
        Transaction::delete((int)$id, $user['id']);
        $this->flash('success', 'Transaction deleted.');
        $this->redirect('/transactions');
    }

    private function fail(array $errors, string $back): never
    {
        $_SESSION['old'] = $_POST;
        foreach ($errors as $e) {
            $this->flash('error', $e);
        }
        $this->redirect($back);
    }

    /** @return array{0:array,1:array} [data, errors] */
    private function validated(int $userId): array
    {
        $type = (string)($_POST['type'] ?? '');
        $amount = (string)($_POST['amount'] ?? '');
        $date = (string)($_POST['tx_date'] ?? '');
        $note = trim((string)($_POST['note'] ?? ''));
        $catId = (string)($_POST['category_id'] ?? '');
        $errors = [];

        if (!in_array($type, ['income', 'expense'], true)) {
            $errors[] = 'Choose a type (income or expense).';
        }
        if (!is_numeric($amount) || (float)$amount <= 0 || (float)$amount > 99999999.99) {
            $errors[] = 'Amount must be a number greater than 0.';
        }
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            $errors[] = 'Enter a valid date.';
        }
        if (mb_strlen($note) > 255) {
            $errors[] = 'Note is too long (max 255 characters).';
        }
        $categoryId = null;
        if ($catId !== '') {
            $cat = Category::find((int)$catId, $userId);
            if (!$cat) {
                $errors[] = 'Selected category is not valid.';
            } else {
                $categoryId = (int)$cat['id'];
            }
        }
        return [[
            'type' => $type, 'amount' => round((float)$amount, 2), 'tx_date' => $date,
            'note' => $note, 'category_id' => $categoryId,
        ], $errors];
    }
}
