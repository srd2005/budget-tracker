<?php
/**
 * Automated functional tests (HTTP level). Usage:
 *   php -S 127.0.0.1:8081 -t public public/index.php     (with DB_NAME=budget_tracker_test)
 *   php tests/run_tests.php http://127.0.0.1:8081
 * Prints a table of test cases with PASS/FAIL.
 */
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8081', '/');
$results = [];

class Client {
    public string $jar;
    public function __construct(public string $base) { $this->jar = tempnam(sys_get_temp_dir(), 'ck'); }
    public function req(string $method, string $path, array $data = []): array {
        $ch = curl_init($this->base . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true, CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_COOKIEJAR => $this->jar, CURLOPT_COOKIEFILE => $this->jar,
        ]);
        if ($method === 'POST') { curl_setopt($ch, CURLOPT_POST, true); curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); }
        $raw = curl_exec($ch);
        $size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headers = substr($raw, 0, $size);
        $loc = preg_match('/^Location:\s*(.+)$/mi', $headers, $m) ? trim($m[1]) : '';
        return ['code' => $code, 'body' => substr($raw, $size), 'loc' => $loc];
    }
    public function follow(string $method, string $path, array $data = []): array {
        $r = $this->req($method, $path, $data);
        if ($r['code'] >= 300 && $r['code'] < 400 && $r['loc']) {
            $r = $this->req('GET', $r['loc']);
        }
        return $r;
    }
    public function csrf(string $path): string {
        $r = $this->req('GET', $path);
        preg_match('/name="csrf" value="([a-f0-9]+)"/', $r['body'], $m);
        return $m[1] ?? '';
    }
}

function check(string $id, string $desc, string $expected, bool $pass, string $actual = ''): void {
    global $results;
    $results[] = [$id, $desc, $expected, $pass ? 'PASS' : 'FAIL', $actual];
}

$tag = bin2hex(random_bytes(3));
$emailA = "a_$tag@test.com"; $emailB = "b_$tag@test.com";
$a = new Client($base); $b = new Client($base);

// TC01 unauthenticated access
$r = $a->req('GET', '/transactions');
check('TC01', 'Open /transactions without logging in', 'Redirect to /login', $r['code'] === 302 && str_ends_with($r['loc'], '/login'), "HTTP {$r['code']} -> {$r['loc']}");

// TC02 register with weak password
$t = $a->csrf('/register');
$r = $a->follow('POST', '/register', ['csrf' => $t, 'name' => 'User A', 'email' => $emailA, 'password' => 'abc', 'confirm' => 'abc']);
check('TC02', 'Register with weak password "abc"', 'Rejected with password error', str_contains($r['body'], 'at least 8 characters'), "HTTP {$r['code']}");

// TC03 register valid
$t = $a->csrf('/register');
$r = $a->follow('POST', '/register', ['csrf' => $t, 'name' => 'User A', 'email' => $emailA, 'password' => 'Passw0rd1', 'confirm' => 'Passw0rd1']);
check('TC03', 'Register with valid data', 'Account created, dashboard shown', str_contains($r['body'], 'Dashboard') && str_contains($r['body'], 'Welcome'), "HTTP {$r['code']}");

// TC04 duplicate email
$c = new Client($base);
$t = $c->csrf('/register');
$r = $c->follow('POST', '/register', ['csrf' => $t, 'name' => 'Dup', 'email' => $emailA, 'password' => 'Passw0rd1', 'confirm' => 'Passw0rd1']);
check('TC04', 'Register with an email that already exists', 'Rejected: already registered', str_contains($r['body'], 'already registered'));

// TC05 wrong password
$t = $c->csrf('/login');
$r = $c->follow('POST', '/login', ['csrf' => $t, 'email' => $emailA, 'password' => 'WrongPass9']);
check('TC05', 'Log in with wrong password', 'Error "Invalid email or password"', str_contains($r['body'], 'Invalid email or password'));

// TC06 CSRF
$r = $c->req('POST', '/login', ['email' => $emailA, 'password' => 'Passw0rd1']);
check('TC06', 'POST /login without CSRF token', 'HTTP 419, not logged in', $r['code'] === 419, "HTTP {$r['code']}");

// Get category ids for A
$form = $a->req('GET', '/transactions/create')['body'];
preg_match_all('/<option value="(\d+)"[^>]*>(Food|Salary)<\/option>/', $form, $m);
$cats = array_combine($m[2], $m[1]);
$month = date('Y-m');

// TC07 create expense
$t = $a->csrf('/transactions/create');
$r = $a->follow('POST', '/transactions', ['csrf' => $t, 'type' => 'expense', 'amount' => '120.50', 'tx_date' => date('Y-m-d'), 'category_id' => $cats['Food'], 'note' => 'Groceries']);
check('TC07', 'Create expense 120.50 (Food)', 'Saved and listed', str_contains($r['body'], 'Transaction added') && str_contains($r['body'], 'Groceries'));

// TC08 invalid amount
$t = $a->csrf('/transactions/create');
$r = $a->follow('POST', '/transactions', ['csrf' => $t, 'type' => 'expense', 'amount' => '-5', 'tx_date' => date('Y-m-d'), 'note' => 'bad']);
check('TC08', 'Create transaction with negative amount', 'Rejected with amount error', str_contains($r['body'], 'greater than 0'));

// TC09 income + dashboard totals
$t = $a->csrf('/transactions/create');
$a->follow('POST', '/transactions', ['csrf' => $t, 'type' => 'income', 'amount' => '1000', 'tx_date' => date('Y-m-d'), 'category_id' => $cats['Salary'], 'note' => 'Pay']);
$r = $a->req('GET', "/?month=$month");
check('TC09', 'Dashboard totals after income 1000 + expense 120.50', 'Income 1,000.00 / Expenses 120.50 / Balance 879.50',
    str_contains($r['body'], '1,000.00 SAR') && str_contains($r['body'], '120.50 SAR') && str_contains($r['body'], '879.50 SAR'));

// find tx id
$list = $a->req('GET', "/transactions?month=$month")['body'];
preg_match('/Groceries.*?transactions\/(\d+)\/edit/s', $list, $m);
$txId = $m[1] ?? '0';

// TC10 edit
$t = $a->csrf("/transactions/$txId/edit");
$r = $a->follow('POST', "/transactions/$txId/update", ['csrf' => $t, 'type' => 'income', 'amount' => '55', 'tx_date' => date('Y-m-d'), 'category_id' => $cats['Salary'], 'note' => 'Edited note']);
check('TC10', 'Edit a transaction (amount, type, note)', 'Updated and shown', str_contains($r['body'], 'Transaction updated') && str_contains($r['body'], 'Edited note'));

// TC11 isolation
$t = $b->csrf('/register');
$b->follow('POST', '/register', ['csrf' => $t, 'name' => 'User B', 'email' => $emailB, 'password' => 'Passw0rd2', 'confirm' => 'Passw0rd2']);
$r = $b->req('GET', "/transactions/$txId/edit");
check('TC11', "User B opens User A's transaction edit page", 'HTTP 404 (data isolated)', $r['code'] === 404, "HTTP {$r['code']}");
$t = $b->csrf('/transactions');
$r = $b->req('POST', "/transactions/$txId/delete", ['csrf' => $t]);
$still = $a->req('GET', "/transactions/$txId/edit");
check('TC12', "User B tries to delete User A's transaction", 'HTTP 404 and record still exists', $r['code'] === 404 && $still['code'] === 200, "delete HTTP {$r['code']}, record HTTP {$still['code']}");

// TC13 delete
$t = $a->csrf('/transactions');
$r = $a->follow('POST', "/transactions/$txId/delete", ['csrf' => $t]);
$gone = $a->req('GET', "/transactions/$txId/edit");
check('TC13', 'Delete own transaction', 'Deleted, edit page now 404', str_contains($r['body'], 'Transaction deleted') && $gone['code'] === 404);

// TC14 category limit + over budget
$t = $a->csrf('/categories');
$a->follow('POST', "/categories/{$cats['Food']}/update", ['csrf' => $t, 'monthly_limit' => '100']);
$t = $a->csrf('/transactions/create');
$a->follow('POST', '/transactions', ['csrf' => $t, 'type' => 'expense', 'amount' => '150', 'tx_date' => date('Y-m-d'), 'category_id' => $cats['Food'], 'note' => 'Dinner']);
$r = $a->req('GET', "/?month=$month");
check('TC14', 'Set Food limit 100, spend 150', 'Dashboard shows "Over budget by 50.00 SAR"', str_contains($r['body'], 'Over budget by 50.00 SAR'));

// TC15 logout
$t = $a->csrf('/');
$a->req('POST', '/logout', ['csrf' => $t]);
$r = $a->req('GET', '/');
check('TC15', 'Log out then open dashboard', 'Redirect to /login', $r['code'] === 302 && str_ends_with($r['loc'], '/login'));

// TC16 XSS escaping
$x = new Client($base);
$t = $x->csrf('/register');
$x->follow('POST', '/register', ['csrf' => $t, 'name' => 'X', 'email' => "x_$tag@test.com", 'password' => 'Passw0rd3', 'confirm' => 'Passw0rd3']);
$t = $x->csrf('/transactions/create');
$r = $x->follow('POST', '/transactions', ['csrf' => $t, 'type' => 'expense', 'amount' => '5', 'tx_date' => date('Y-m-d'), 'note' => '<script>alert(1)</script>']);
check('TC16', 'Note containing <script> tag', 'Output is HTML-escaped', !str_contains($r['body'], '<script>alert(1)') && str_contains($r['body'], '&lt;script&gt;'));

$pass = count(array_filter($results, fn($r) => $r[3] === 'PASS'));
foreach ($results as $r) { printf("%-5s %-4s %s\n", $r[0], $r[3], $r[1]); }
printf("\n%d/%d passed\n", $pass, count($results));
file_put_contents(__DIR__ . '/results.json', json_encode($results, JSON_PRETTY_PRINT));
exit($pass === count($results) ? 0 : 1);
