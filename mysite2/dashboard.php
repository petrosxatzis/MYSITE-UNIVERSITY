
            <?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: log.php');
    exit;
}

$isTeacher = (($_SESSION['role_id'] ?? '') === 'teacher');
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | University Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="dash.css">
</head>
<body>

<header>
    <div class="logo">MY UNIVERSITY</div>
    <div class="user">
        <?php echo htmlspecialchars($_SESSION['username']); ?>
        (<?php echo htmlspecialchars($_SESSION['role_id']); ?>)
        <a href="logout.php">Αποσύνδεση</a>
    </div>
</header>

<main>
    <section class="welcome">
        <h1>
            Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION['username']); ?>
            <?php echo $isTeacher ? '👨‍🏫' : '👋'; ?>
        </h1>
        <p>
            <?php echo $isTeacher
                ? 'Πίνακας Καθηγητή — διαχείριση μαθημάτων, εργασιών και βαθμολογιών.'
                : 'Πίνακας Φοιτητή — πρόσβαση σε μαθήματα και ανακοινώσεις.'; ?>
        </p>
    </section>

    <section class="cards">

        <?php if ($isTeacher): ?>

            <a class="card card-link" href="teacher_courses.php">
                <h3>Διαχείριση Μαθημάτων</h3>
                <p>Δημιουργία μαθημάτων και πρόσβαση σε εργασίες / υποβολές.</p>
            </a>

            <div class="card">
                <h3>Ανακοινώσεις Τμήματος</h3>
                <p>Δημοσίευση ανακοινώσεων προς όλους τους φοιτητές.</p>
            </div>

            <div class="card">
                <h3>Ώρες Γραφείου</h3>
                <p>Ορισμός διαθέσιμων ωρών για επικοινωνία.</p>
            </div>

        <?php else: ?>

            <a class="card card-link" href="student_courses.php">
                <h3>Μαθήματα</h3>
                <p>Πρόσβαση σε εκπαιδευτικό υλικό και πρόγραμμα μαθημάτων.</p>
            </a>

            <a class="card card-link" href="student_announcements.php">
                <h3>Ανακοινώσεις</h3>
                <p>Δείτε τις τελευταίες ανακοινώσεις του ιδρύματος.</p>
            </a>

            <a class="card card-link" href="student_grades.php">
                <h3>Βαθμολογία</h3>
                <p>Προβολή βαθμολογιών και προόδου στα μαθήματα.</p>
            </a>

            <a class="card card-link" href="student_profile.php">
                <h3>Προφίλ</h3>
                <p>Επεξεργασία προσωπικών στοιχείων χρήστη.</p>
            </a>

        <?php endif; ?>

    </section>
</main>

<div class="popup" id="welcomePopup">
    <div class="popup-box">
        <h2>Καλώς ήρθες 🎓</h2>
        <p>
            <?php echo htmlspecialchars($_SESSION['username']); ?>,
            η σύνδεσή σου ολοκληρώθηκε με επιτυχία.
        </p>
        <button id="popupBtn">Συνέχεια</button>
    </div>
</div>

<script>
(function () {
    const popup = document.getElementById('welcomePopup');
    const btn = document.getElementById('popupBtn');

    function hidePopup() {
        if (popup) popup.style.display = 'none';
    }

    if (btn) btn.addEventListener('click', hidePopup);
    if (popup) popup.addEventListener('click', e => { if (e.target === popup) hidePopup(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') hidePopup(); });
})();
</script>

</body>
</html>
