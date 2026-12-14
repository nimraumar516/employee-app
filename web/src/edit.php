<?php
require __DIR__ . '/db.php';

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) { http_response_code(404); header_html('Not Found'); echo '<p id="not-found">Employee not found.</p>'; footer_html(); exit; }

$stmt = db()->prepare('SELECT name, email, position, salary FROM employees WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) { http_response_code(404); header_html('Not Found'); echo '<p id="not-found">Employee not found.</p>'; footer_html(); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    [$data, $errors] = validate_employee($_POST);
    if (!$errors) {
        try {
            $stmt = db()->prepare('UPDATE employees SET name = ?, email = ?, position = ?, salary = ? WHERE id = ?');
            $salary = (float)$data['salary'];
            $stmt->bind_param('sssdi', $data['name'], $data['email'], $data['position'], $salary, $id);
            $stmt->execute();
            flash('Employee updated successfully.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) {
                $errors[] = 'An employee with this email already exists.';
            } else {
                error_log($ex->getMessage());
                $errors[] = 'Could not update employee.';
            }
        }
    }
}

header_html('Edit Employee');
$action = 'edit.php?id=' . $id;
$submitLabel = 'Update';
require __DIR__ . '/form.php';
footer_html();
