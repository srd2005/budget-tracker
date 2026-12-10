<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = $this->requireAuth();
        $month = $_GET['month'] ?? date('Y-m');
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = date('Y-m');
        }
        $totals = Transaction::totals($user['id'], $month);
        $this->render('dashboard/index', [
            'title'      => 'Dashboard',
            'month'      => $month,
            'totals'     => $totals,
            'balance'    => $totals['income'] - $totals['expense'],
            'byCategory' => Transaction::expensesByCategory($user['id'], $month),
            'recent'     => array_slice(Transaction::list($user['id'], ['month' => $month]), 0, 5),
        ]);
    }
}
