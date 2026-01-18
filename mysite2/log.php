<?php
session_start();
require_once 'db.php';

$message = '';

if (isset($_GET['registered'])) {
    $message = 'Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $message = 'Συμπληρώστε email και κωδικό.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            $message = 'Λάθος email ή κωδικός.';
        } elseif (!password_verify($password, $user['password_hash'])) {
            $message = 'Λάθος email ή κωδικός.';
        } else {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id']  = $user['role'];

            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Σύνδεση | University Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="site.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-left">
            <div class="auth-logo">My University</div>
            <h1>Πύλη Ηλεκτρονικών Υπηρεσιών</h1>
            <p>
                Συνδεθείτε με τα ιδρυματικά σας στοιχεία για πρόσβαση στις
                ακαδημαϊκές υπηρεσίες, μαθήματα και ανακοινώσεις.
            </p>
            <ul class="auth-highlights">
                <li>Ασφαλής πρόσβαση</li>
                <li>Φοιτητές &amp; Καθηγητές</li>
                <li>24/7 online υπηρεσίες</li>
            </ul>
        </div>

        <div class="auth-right">
            <h2>Σύνδεση χρήστη</h2>
            <p class="auth-subtitle">Εισάγετε το ιδρυματικό email και τον κωδικό σας.</p>

            <?php if (!empty($message)): ?>
                <div class="alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="post" class="auth-form">
                <div class="form-group">
                    <label for="email">Ιδρυματικό email</label>
                    <input type="email" id="email" name="email"
                           placeholder="name@university.gr" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="password">Κωδικός πρόσβασης</label>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••" required autocomplete="off">
                </div>

                <button type="submit" class="btn-primary">Σύνδεση</button>

                <div class="form-footer">
                    <a href="#">Ξέχασα τον κωδικό μου</a>
                </div>
            </form>

            <div class="auth-bottom">
                Δεν έχετε λογαριασμό;
                <a href="register.php">Εγγραφή νέου χρήστη</a>
            </div>
        </div>

    </div>

    <footer class="auth-footer">
        &copy; <?php echo date('Y'); ?> My University · Τμήμα Πληροφορικής
    </footer>
</div>

</body>
</html>
