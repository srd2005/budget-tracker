<?php
/**
 * Optional demo data:  php database/seed.php
 * Creates demo@example.com / Demo1234 with sample categories and transactions (for the presentation).
 */
declare(strict_types=1);
define('APP_PATH', __DIR__ . '/../app');
define('ROOT_PATH', dirname(__DIR__));
require APP_PATH . '/helpers.php';
spl_autoload_register(function ($c) { $f = APP_PATH . '/' . str_replace('\\', '/', substr($c, 4)) . '.php'; if (is_file($f)) require $f; });

use App\Core\Database;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;

if (User::findByEmail('demo@example.com')) { echo "Demo user already exists.\n"; exit; }
$id = User::create('Demo User', 'demo@example.com', 'Demo1234');
Category::seedDefaults($id);
$cats = array_column(Category::all($id), 'id', 'name');
Category::updateLimit((int)$cats['Food'], $id, 800);
Category::updateLimit((int)$cats['Transport'], $id, 300);
Category::updateLimit((int)$cats['Shopping'], $id, 400);
$m = date('Y-m');
$rows = [
  ['income', 9000, "$m-01", 'Salary', 'Monthly salary'],
  ['expense', 2500, "$m-02", 'Bills', 'Rent'],
  ['expense', 420.75, "$m-03", 'Food', 'Groceries'],
  ['expense', 180, "$m-05", 'Transport', 'Fuel'],
  ['expense', 560, "$m-06", 'Shopping', 'Clothes'],
  ['expense', 95.5, "$m-08", 'Food', 'Restaurant'],
  ['expense', 210, "$m-09", 'Bills', 'Electricity & internet'],
  ['income', 600, "$m-10", 'Other', 'Freelance task'],
];
foreach ($rows as [$type, $amt, $date, $cat, $note]) {
    Transaction::create($id, ['type' => $type, 'amount' => $amt, 'tx_date' => $date, 'category_id' => (int)$cats[$cat], 'note' => $note]);
}
echo "Demo user created: demo@example.com / Demo1234\n";
