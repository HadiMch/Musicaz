<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);

if (!isset($_SESSION['email']) || ($_SESSION['category'] ?? '') !== 'A') {
    http_response_code(403);
    exit('Forbidden: administrator access is required.');
}

$con = mysqli_connect(
    getenv('MUSICAZ_DB_HOST') ?: 'localhost',
    getenv('MUSICAZ_DB_USER') ?: 'root',
    getenv('MUSICAZ_DB_PASSWORD') ?: '',
    getenv('MUSICAZ_DB_NAME') ?: 'authen'
);
if (!$con) {
    http_response_code(500);
    exit('Database connection failed.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Musicaz Admin</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="p-3 bg-dark text-white text-center py-3">
    <h1>Admin Page</h1>
</header>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="home.html">Musicaz</a>
    <div class="navbar-nav ml-auto">
        <a class="nav-link" href="logout.php">Logout</a>
    </div>
</nav>
<main class="container my-5">
    <h2>Administrator dashboard</h2>
    <h3>Registered accounts</h3>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="thead-dark"><tr><th>Email</th><th>Account type</th></tr></thead>
            <tbody>
            <?php
            $accounts = $con->query('SELECT email, category FROM login');
            if ($accounts) {
                while ($row = $accounts->fetch_assoc()) {
                    echo '<tr><td>' . htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') .
                        '</td><td>' . htmlspecialchars($row['category'], ENT_QUOTES, 'UTF-8') . '</td></tr>';
                }
            }
            ?>
            </tbody>
        </table>
    </div>
    <h3>Feedback</h3>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="thead-dark"><tr><th>Name</th><th>Email</th><th>Feedback</th></tr></thead>
            <tbody>
            <?php
            $feedback = $con->query('SELECT * FROM feedback');
            if ($feedback) {
                while ($row = $feedback->fetch_row()) {
                    echo '<tr><td>' . htmlspecialchars((string) ($row[1] ?? ''), ENT_QUOTES, 'UTF-8') .
                        '</td><td>' . htmlspecialchars((string) ($row[2] ?? ''), ENT_QUOTES, 'UTF-8') .
                        '</td><td>' . htmlspecialchars((string) ($row[3] ?? ''), ENT_QUOTES, 'UTF-8') . '</td></tr>';
                }
            }
            ?>
            </tbody>
        </table>
    </div>
</main>
<footer class="bg-light text-center py-3">
    <div class="Footer">&copy; 2024 LIU<br>Hadi Mcheimech</div>
</footer>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
<?php $con->close(); ?>
