
 <?php
session_start();
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username         = trim($_POST['username'] ?? '');
    $email            = trim($_POST['uni_email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $role             = $_POST['role'] ?? '';
    $special_code     = trim($_POST['special_code'] ?? '');

    if ($username === '' || $email === '' || $password === '' || $password_confirm === '' || $role === '' || $special_code === '') {
        $message = 'Συμπληρώστε όλα τα πεδία.';
    } elseif ($password !== $password_confirm) {
        $message = 'Οι κωδικοί πρόσβασης δεν ταιριάζουν.';
    } elseif (!in_array($role, ['student', 'teacher'], true)) {
        $message = 'Μη έγκυρος ρόλος χρήστη.';
    } else {
        $validStudentCode = 'STUD2025';
        $validTeacherCode = 'PROF2025';

        if ($role === 'student' && $special_code !== $validStudentCode) {
            $message = 'Λάθος ειδικός κωδικός για φοιτητή.';
        } elseif ($role === 'teacher' && $special_code !== $validTeacherCode) {
            $message = 'Λάθος ειδικός κωδικός για καθηγητή.';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $message = 'Το email χρησιμοποιείται ήδη.';
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    INSERT INTO users (username, email, password_hash, role)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$username, $email, $password_hash, $role]);

                header('Location: log.php?registered=1');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Εγγραφή | University Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="reg.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-card">

        <div class="auth-left">
            <div class="auth-logo">My University</div>
            <h1>Δημιουργία λογαριασμού</h1>
            <p>
                Συμπληρώστε τα στοιχεία σας για να αποκτήσετε πρόσβαση
                στις ηλεκτρονικές υπηρεσίες του ιδρύματος ως φοιτητής ή καθηγητής.
            </p>
            <ul class="auth-highlights">
                <li>Ιδρυματικός λογαριασμός</li>
                <li>Ρόλος Φοιτητή ή Καθηγητή</li>
                <li>Ασφαλής πρόσβαση στις υπηρεσίες</li>
            </ul>
        </div>

        <div class="auth-right">
            <h2>Εγγραφή χρήστη</h2>
            <p class="auth-subtitle">
                Συμπληρώστε τα παρακάτω πεδία για να δημιουργήσετε νέο λογαριασμό.
            </p>

            <?php if (!empty($message)): ?>
                <div class="alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="post" class="auth-form" autocomplete="off">
                <div class="form-group">
                    <label for="username">Ονοματεπώνυμο / Username</label>
                    <input type="text" id="username" name="username"
                           placeholder="Πλήρες ονοματεπώνυμο ή username" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="email">Ιδρυματικό email</label>
                    <input type="email" id="email" name="uni_email"
                           placeholder="name@university.gr" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="password">Κωδικός πρόσβασης</label>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••" required autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="password_confirm">Επιβεβαίωση κωδικού</label>
                    <input type="password" id="password_confirm" name="password_confirm"
                           placeholder="Επαναλάβετε τον κωδικό" required autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label for="role">Ρόλος χρήστη</label>
                    <select id="role" name="role" required>
                        <option value="">-- Επιλέξτε ρόλο --</option>
                        <option value="student">Φοιτητής</option>
                        <option value="teacher">Καθηγητής</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="special_code">Ειδικός κωδικός εγγραφής</label>
                    <input type="text" id="special_code" name="special_code"
                           placeholder="STUD2025 ή PROF2025" required autocomplete="off">
                </div>

                <button type="submit" class="btn-primary">Ολοκλήρωση εγγραφής</button>

                <div class="form-footer">
                    <a href="log.php">Έχω ήδη λογαριασμό – Μετάβαση σε σύνδεση</a>
                </div>
            </form>

            <div class="auth-bottom">
                Με την εγγραφή σας αποδέχεστε τους όρους χρήσης
                της πλατφόρμας του Πανεπιστημίου.
            </div>
        </div>

    </div>

    <footer class="auth-footer">
        &copy; <?php echo date('Y'); ?> My University · Τμήμα Πληροφορικής
    </footer>
</div>

</body>
</html>
