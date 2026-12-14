<?php
// Database connection + small helpers shared by all pages.
// Credentials come from environment variables (set by docker-compose), never hard-coded.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db(): mysqli {
    static $conn = null;
    if ($conn === null) {
        try {
            $conn = new mysqli(
                getenv('DB_HOST') ?: 'db',
                getenv('DB_USER') ?: '',
                getenv('DB_PASSWORD') ?: '',
                getenv('DB_NAME') ?: 'employees_db'
            );
            $conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            error_log('DB connection failed: ' . $e->getMessage());
            http_response_code(500);
            exit('<h3 id="db-error">Database is unavailable. Please try again later.</h3>');
        }
    }
    return $conn;
}

function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/** Validate employee form input. Returns [cleanData, errors]. */
function validate_employee(array $in): array {
    $data = [
        'name'     => trim($in['name'] ?? ''),
        'email'    => trim($in['email'] ?? ''),
        'position' => trim($in['position'] ?? ''),
        'salary'   => trim($in['salary'] ?? ''),
    ];
    $errors = [];
    if ($data['name'] === '' || mb_strlen($data['name']) > 50) {
        $errors[] = 'Name is required (max 50 characters).';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($data['email']) > 100) {
        $errors[] = 'A valid email is required.';
    }
    if ($data['position'] === '' || mb_strlen($data['position']) > 50) {
        $errors[] = 'Position is required (max 50 characters).';
    }
    if (!is_numeric($data['salary']) || (float)$data['salary'] < 0 || (float)$data['salary'] > 99999999) {
        $errors[] = 'Salary must be a non-negative number.';
    }
    return [$data, $errors];
}

function csrf_token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function check_csrf(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Invalid request.');
    }
}

function flash(?string $msg = null): ?string {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function header_html(string $title): void {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' | Employee Manager</title>';
    echo '<link rel="stylesheet" href="style.css"></head><body>';
    echo '<nav><a id="nav-home" href="index.php">Employee Manager</a>';
    echo '<a id="nav-add" href="add.php">Add Employee</a></nav><main>';
    echo '<h1 id="page-title">' . e($title) . '</h1>';
    $f = flash();
    if ($f) echo '<div class="flash" id="flash">' . e($f) . '</div>';
}

function footer_html(): void {
    echo '</main><footer id="footer">CSC418 DevOps &middot; Assignment 3</footer></body></html>';
}
