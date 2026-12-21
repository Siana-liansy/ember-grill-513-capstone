<?php
session_start();
require __DIR__ . '/../includes/helpers.php';
$success = $_SESSION['support_ok'] ?? null;
unset($_SESSION['support_ok']);
$error = $_SESSION['support_err'] ?? null;
unset($_SESSION['support_err']);
$old = $_SESSION['support_old'] ?? [];
unset($_SESSION['support_old']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Customer support &middot; Ember Grill</title>
<link rel="stylesheet" href="../assets/style.css?v=12">
</head>
<body>
<header class="site-header">
    <div class="brand"><span class="flame">&#9670;</span><div><h1>Ember Grill</h1><p>Customer support &middot; Sydney CBD</p></div></div>
    <nav class="site-nav"><a href="../index.php?r=home">Back to site</a></nav>
</header>
<main class="wrap">
<h2>Customer support</h2>
<?php if ($success): ?><p class="ok"><?= h($success) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?>
<form class="panel" method="post" action="send.php">
    <label>Name <input type="text" name="name" required value="<?= h($old['name'] ?? '') ?>"></label>
    <label>Email <input type="email" name="email" required value="<?= h($old['email'] ?? '') ?>"></label>
    <label>Subject (max 80) <input type="text" name="subject" maxlength="80" required value="<?= h($old['subject'] ?? '') ?>"></label>
    <label>Message (min 10) <textarea name="message" rows="6" minlength="10" required><?= h($old['message'] ?? '') ?></textarea></label>
    <button class="btn" type="submit">Send message</button>
</form>
<p class="muted">Four fields, validated in the browser and again on the server. Every submission is emailed to you and to the restaurant, and saved as a support ticket.</p>
</main>
<footer class="site-footer"><p>Ember Grill &middot; ICTWEB513 Capstone</p></footer>
</body>
</html>

