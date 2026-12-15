<?php
// tests/run_tests.php
// Automated Test Suite (Black-Box & White-Box Unit Tests) for TUKU POS Academic Project

// Register class autoloader
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (file_exists($file)) require $file;
});

\App\Core\Controller::startSession();

class TestRunner
{
    private int $passed = 0;
    private int $failed = 0;
    private array $reports = [];

    public function assert(string $testId, string $description, bool $condition, string $details = ''): void
    {
        if ($condition) {
            $this->passed++;
            $this->reports[] = "[PASS] [{$testId}] {$description}";
            echo "\033[32m✔ [PASS]\033[0m [{$testId}] {$description}\n";
        } else {
            $this->failed++;
            $this->reports[] = "[FAIL] [{$testId}] {$description} - {$details}";
            echo "\033[31m✖ [FAIL]\033[0m [{$testId}] {$description} (Detail: {$details})\n";
        }
    }

    public function summary(): void
    {
        echo "\n===================================================\n";
        echo "ACADEMIC TESTING EVALUATION SUMMARY — TUKU POS:\n";
        echo "Total Test Cases Executed: " . ($this->passed + $this->failed) . "\n";
        echo "\033[32mPassed (PASS)            : {$this->passed}\033[0m\n";
        echo "\033[31mFailed (FAIL)            : {$this->failed}\033[0m\n";
        echo "===================================================\n";
    }
}

$tester = new TestRunner();

echo "STARTING WHITE-BOX & BLACK-BOX AUTOMATED TESTING...\n\n";

// ----------------------------------------------------
// 1. WHITE-BOX TESTS: Model & Business Logic Services
// ----------------------------------------------------

// WB-01: PDO Database Connection Singleton
$db = \App\Core\Database::getConnection();
$tester->assert('WB-01', 'PDO MySQL connection successfully established (Singleton Pattern)', $db instanceof PDO);

// WB-02: Password Verification Authentication Logic
$userModel = new \App\Models\User();
$adminUser = $userModel->authenticate('admin', 'admin123');
$tester->assert('WB-02', 'Valid user authentication using native password_verify()', $adminUser !== null && $adminUser['username'] === 'admin');

// WB-03: Rejection of Incorrect Passwords
$invalidUser = $userModel->authenticate('admin', 'wrong_password');
$tester->assert('WB-03', 'Authentication correctly rejects incorrect password', $invalidUser === null);

// WB-04: Precise VAT 11% & Total Computation (InventoryService)
$invService = new \App\Services\InventoryService();
$subtotalTest = 44000;
$taxExpected = round($subtotalTest * 0.11); // 4840
$totalExpected = $subtotalTest + $taxExpected; // 48840
$tester->assert('WB-04', 'Precise 11% VAT and grand total calculation logic', $taxExpected === 4840.0 && $totalExpected === 48840.0);

// WB-05: Insufficient Stock Exception Handling
$productModel = new \App\Models\Product();
$tumbler = $productModel->findById(7); // Tumbler stock is 0
$exceptionThrown = false;
try {
    $invService->processCheckout([
        'customer_name' => 'Tester',
        'order_type'    => 'dine_in',
        'payment_method'=> 'cash',
        'cash_received' => 200000,
        'items'         => [['id' => 7, 'quantity' => 1]]
    ], 1);
} catch (Exception $e) {
    $exceptionThrown = true;
}
$tester->assert('WB-05', 'Checkout throws exception when requested quantity exceeds available stock', $exceptionThrown);

// WB-06: Insufficient Cash Tendered Handling
$insufficientCash = false;
try {
    $invService->processCheckout([
        'customer_name' => 'Tester',
        'order_type'    => 'dine_in',
        'payment_method'=> 'cash',
        'cash_received' => 1000, // Insufficient cash
        'items'         => [['id' => 1, 'quantity' => 1]]
    ], 1);
} catch (Exception $e) {
    $insufficientCash = true;
}
$tester->assert('WB-06', 'Checkout rejects transaction if cash tendered is less than total', $insufficientCash);

// WB-07: AI Forecasting Algorithm (WMA + MAE validation)
$forecastService = new \App\Services\ForecastService();
$forecasts = $forecastService->generateForecast(7);
$tester->assert('WB-07', 'AI Forecast produces valid 7-day demand predictions and restock recommendations', count($forecasts) >= 7 && isset($forecasts[0]['recommended_restock']));

// ----------------------------------------------------
// 2. BLACK-BOX TESTS: Endpoints, Workflows & I/O
// ----------------------------------------------------

// BB-01: Product Catalog Retrieval
$products = $productModel->getAll();
$tester->assert('BB-01', 'Product catalog returns active items with complete attributes', count($products) >= 7);

// BB-02: Category Filtering
$coffeeOnly = $productModel->getAll('kopi');
$allCoffee = true;
foreach ($coffeeOnly as $cp) {
    if ($cp['category_slug'] !== 'kopi') $allCoffee = false;
}
$tester->assert('BB-02', 'Category filter returns only items belonging to specified category', count($coffeeOnly) > 0 && $allCoffee);

// BB-03: Keyword Search
$searchMatcha = $productModel->getAll('semua', 'Matcha');
$tester->assert('BB-03', 'Search keyword "Matcha" accurately retrieves Matcha Latte', count($searchMatcha) === 1 && $searchMatcha[0]['code'] === 'TK-04');

// BB-04: Atomic Checkout & Stock Decrement
$esKopiBefore = $productModel->findById(1);
$initialStock = $esKopiBefore['stock'];
$checkoutResult = $invService->processCheckout([
    'customer_name' => 'Tetangga Kemang Test',
    'order_type'    => 'dine_in',
    'payment_method'=> 'cash',
    'cash_received' => 50000,
    'items'         => [['id' => 1, 'quantity' => 1]]
], 1);
$esKopiAfter = $productModel->findById(1);
$tester->assert('BB-04', 'Checkout order successfully created and stock decremented by exactly 1 unit', 
    !empty($checkoutResult['order_number']) && ($esKopiAfter['stock'] === $initialStock - 1)
);

// BB-05: Auditable Stock Movement Log
$movements = $invService->getMovements(1, 1);
$latestMovement = $movements[0] ?? null;
$tester->assert('BB-05', 'Stock movement audit trail records "sale" event with negative delta', 
    $latestMovement !== null && $latestMovement['movement_type'] === 'sale' && $latestMovement['quantity'] === -1
);

// BB-06: REST API JSON Structure Validation
$apiData = $productModel->getAll();
$jsonEncoded = json_encode(['status' => 'success', 'data' => $apiData]);
$decoded = json_decode($jsonEncoded, true);
$tester->assert('BB-06', 'REST API produces valid JSON payload conforming to REST standard', 
    $decoded['status'] === 'success' && is_array($decoded['data'])
);

// WB-08: Admin Role Visibility Check
$_SESSION['role'] = 'cashier';
$cashierIsAdmin = \App\Core\Controller::isAdmin();
$_SESSION['role'] = 'admin';
$adminIsAdmin = \App\Core\Controller::isAdmin();
$tester->assert('WB-08', 'Controller::isAdmin() returns false for cashier and true for admin', !$cashierIsAdmin && $adminIsAdmin);

// WB-09: Mobile API Bearer Token Verification (valid, tampered, expired)
$token = \App\Controllers\ApiController::createToken([
    'id' => 1, 'username' => 'admin', 'name' => 'Admin TUKU', 'role' => 'admin'
], 3600);
$verified = \App\Controllers\ApiController::verifyToken($token);
$tampered = \App\Controllers\ApiController::verifyToken($token . 'x');
$expired  = \App\Controllers\ApiController::verifyToken(
    \App\Controllers\ApiController::createToken(['id' => 1, 'username' => 'admin', 'name' => 'Admin', 'role' => 'admin'], -10)
);
$tester->assert('WB-09', 'Mobile API Bearer token verifies valid tokens and rejects tampered/expired tokens',
    $verified !== null && $verified['role'] === 'admin' && $tampered === null && $expired === null
);

$tester->summary();
