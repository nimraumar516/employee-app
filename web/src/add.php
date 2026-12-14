<?php
require __DIR__ . '/db.php';

$data = ['name' => '', 'email' => '', 'position' => '', 'salary' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    [$data, $errors] = validate_employee($_POST);
    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO employees (name, email, position, salary) VALUES (?, ?, ?, ?)');
            $salary = (float)$data['salary'];
            $stmt->bind_param('sssd', $data['name'], $data['email'], $data['position'], $salary);
            $stmt->execute();
            flash('Employee added successfully.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) {
                $errors[] = 'An employee with this email already exists.';
            } else {
                error_log($ex->getMessage());
                $errors[] = 'Could not save employee.';
            }
        }
    }
}

header_html('Add Employee');
$action = 'add.php';
$submitLabel = 'Save';
require __DIR__ . '/form.php';
footer_html();
