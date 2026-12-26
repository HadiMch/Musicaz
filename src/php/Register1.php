<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    header('Location: index.html?message=Please%20enter%20a%20valid%20email%20and%20password.');
    exit();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $con = mysqli_connect(
    getenv('MUSICAZ_DB_HOST') ?: 'localhost',
    getenv('MUSICAZ_DB_USER') ?: 'root',
    getenv('MUSICAZ_DB_PASSWORD') ?: '',
    getenv('MUSICAZ_DB_NAME') ?: 'authen'
);
    $check = $con->prepare('SELECT email FROM login WHERE email = ? LIMIT 1');
    $check->bind_param('s', $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        $con->close();
        header('Location: index.html?message=Email%20already%20exists.');
        exit();
    }
    $check->close();

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $con->prepare('INSERT INTO login (email, password, category) VALUES (?, ?, ?)');
    $category = 'N';
    $insert->bind_param('sss', $email, $passwordHash, $category);
    $insert->execute();
    $insert->close();
    $con->close();

    header('Location: index.html?message=Registration%20successful.');
    exit();
} catch (mysqli_sql_exception $exception) {
    if (isset($con) && $con instanceof mysqli) {
        $con->close();
    }
    error_log('Musicaz registration failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Registration could not be completed.');
}
