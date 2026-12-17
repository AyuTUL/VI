<?php
require __DIR__ . '/config/functions.php';
if (!empty($_SESSION['user_id'])) {
    redirect('index.php');
}

$error = '';
$email = strtolower(post('email'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_post();
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    $stmt = $pdo->prepare('SELECT user_id, full_name, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);   // stops session fixation
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['user_name'] = $user['full_name'];
        redirect('index.php');
    }
    $error = 'Wrong email or password.';
}
page_top('Log in');
?>
<form method="post" class="box">
    <?php if ($error): ?><p class="message" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?= csrf_field() ?>
    <label>Email<input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Password<input type="password" name="password" required></label>
    <button>Log in</button>
</form>
<?php page_bottom(); ?>
