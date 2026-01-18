<?php
require_once 'auth.php';
require_role('student');
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Προφίλ | Student</title>
  <link rel="stylesheet" href="dash.css">
</head>
<body>

<header>
  <div class="logo">MY UNIVERSITY</div>
  <div class="user">
    <?php echo htmlspecialchars($_SESSION['username']); ?> (student)
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Αποσύνδεση</a>
  </div>
</header>

<main>
  <section class="welcome">
    <h1>Προφίλ 👤</h1>
    <p>Βασικά στοιχεία λογαριασμού.</p>
  </section>

  <section class="cards" style="margin-top:20px;">
    <div class="card">
      <h3>Στοιχεία Χρήστη</h3>
      <p><strong>Όνομα:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
      <p><strong>Ρόλος:</strong> student</p>
    </div>
  </section>
</main>

</body>
</html>
