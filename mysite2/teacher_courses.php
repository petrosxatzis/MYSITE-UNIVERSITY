<?php
require_once 'auth.php';
require_role('teacher');
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $message = 'Συμπλήρωσε τίτλο μαθήματος.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO courses (title, description, teacher_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $description, $_SESSION['user_id']]);
        $message = 'Το μάθημα δημιουργήθηκε!';
    }
}

$stmt = $pdo->prepare("SELECT id, title, description, created_at FROM courses WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Καθηγητής | Μαθήματα</title>
  <link rel="stylesheet" href="dash.css">
</head>
<body>

<header>
  <div class="logo">MY UNIVERSITY</div>
  <div class="user">
    <?php echo htmlspecialchars($_SESSION['username']); ?> (teacher)
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Αποσύνδεση</a>
  </div>
</header> d

<main>
  <section class="welcome">
    <h1>Διαχείριση Μαθημάτων 👨‍🏫</h1>
    <p>Δημιουργία και προβολή μαθημάτων που διδάσκεις.</p>
  </section>

  <?php if ($message !== ''): ?>
    <div class="welcome" style="margin-top:16px;">
      <p><?php echo htmlspecialchars($message); ?></p>
    </div>
  <?php endif; ?>

  <section class="cards" style="margin-top:20px;">
    <div class="card">
      <h3>Νέο Μάθημα</h3>
      <form method="post" style="margin-top:12px; display:grid; gap:10px;">
        <input type="text" name="title" placeholder="Τίτλος μαθήματος" required>
        <textarea name="description" placeholder="Περιγραφή (προαιρετικό)" rows="4"></textarea>
        <button type="submit" class="btn-primary">Δημιουργία</button>
      </form>
    </div>

    <div class="card">
      <h3>Τα Μαθήματά μου</h3>
      <?php if (!$courses): ?>
        <p>Δεν υπάρχει κανένα μάθημα ακόμα.</p>
      <?php else: ?>
        <div style="display:grid; gap:10px; margin-top:12px;">
          <?php foreach ($courses as $c): ?>
            <div style="padding:12px; border:1px solid #e5e7eb; border-radius:12px;">
              <strong><?php echo htmlspecialchars($c['title']); ?></strong>
              <div style="color:#475569; font-size:14px; margin-top:6px;">
                <?php echo nl2br(htmlspecialchars($c['description'] ?? '')); ?>
              </div>
              <div style="margin-top:10px;">
                <a href="teacher_assignments.php?course_id=<?php echo (int)$c['id']; ?>">Εργασίες</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

</body>
</html>
