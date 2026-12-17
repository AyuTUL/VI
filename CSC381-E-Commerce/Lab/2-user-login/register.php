<?php
require __DIR__ . '/config/functions.php';
if (!empty($_SESSION['user_id'])) {
    redirect('index.php');
}

$error = '';
$name = post('full_name');
$email = strtolower(post('email'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_post();
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Enter your name (max 100 characters).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Password must be 8 to 72 characters.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('Account created. Log in now.');
            redirect('login.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') {   // 23000 = UNIQUE email broken
                throw $ex;
            }
            $error = 'This email is already registered.';
        }
    }
}
page_top('Register');
?>
<form method="post" class="box">
    <?php if ($error): ?><p class="message" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?= csrf_field() ?>
    <label>Full name<input name="full_name" maxlength="100" value="<?= e($name) ?>" required></label>
    <label>Email<input type="email" name="email" maxlength="150" value="<?= e($email) ?>" required></label>
    <label>Password<input type="password" name="password" minlength="8" maxlength="72" required></label>
    <button>Register</button>
</form>
<?php page_bottom(); ?>
