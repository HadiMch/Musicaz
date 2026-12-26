<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    header('Location: index.html?message=Invalid%20email%20or%20password.');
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
    $stmt = $con->prepare('SELECT email, password, category FROM login WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->bind_result($storedEmail, $storedPassword, $category);

    $authenticated = false;
    if ($stmt->fetch()) {
        $authenticated = password_verify($password, $storedPassword);

        // Upgrade legacy plaintext passwords after a successful login.
        if (!$authenticated && hash_equals((string) $storedPassword, $password)) {
            $authenticated = true;
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt->close();

            $upgrade = $con->prepare('UPDATE login SET password = ? WHERE email = ?');
            $upgrade->bind_param('ss', $newHash, $storedEmail);
            $upgrade->execute();
            $upgrade->close();
        } else {
            $stmt->close();
        }
    } else {
        $stmt->close();
    }

    $con->close();

    if (!$authenticated) {
        header('Location: index.html?message=You%20have%20entered%20a%20wrong%20email%20or%20password.');
        exit();
    }

    session_regenerate_id(true);
    $_SESSION['email'] = $storedEmail;
    $_SESSION['category'] = $category;

    if ($category === 'A') {
        header('Location: Admin.php');
    } else {
        header('Location: home.html');
    }
    exit();
} catch (mysqli_sql_exception $exception) {
    if (isset($con) && $con instanceof mysqli) {
        $con->close();
    }
    error_log('Musicaz login failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Login could not be completed.');
}
