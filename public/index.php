<?php

declare(strict_types=1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';


function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
 

function post(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}


$name    = '';
$email   = '';
$message = '';
$errors  = [];

//this is for if staements
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $name    = post('name');
    $email   = post('email');
    $message = post('message');

    
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be 2–60 characters.';
    }

    
    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email.';
    }

    
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be 10–1000 characters.';
    }

    
    if (empty($errors)) {
        header('Location: success.php', true, 303);
        exit;
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 40px auto; padding: 0 16px; }
        label { display: block; margin-top: 14px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        .error { color: #c0392b; font-size: 0.9em; }
        button { margin-top: 18px; padding: 10px 20px; }
    </style>
</head>
<body>
    <h1>Contact Us</h1>

    <form method="post" action="index.php" novalidate>
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>">
            <?php if (isset($errors['name'])): ?>
                <p class="error"><?= e($errors['name']) ?></p>
            <?php endif; ?>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>">
            <?php if (isset($errors['email'])): ?>
                <p class="error"><?= e($errors['email']) ?></p>
            <?php endif; ?>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5"><?= e($message) ?></textarea>
            <?php if (isset($errors['message'])): ?>
                <p class="error"><?= e($errors['message']) ?></p>
            <?php endif; ?>

            <button type="submit">Send</button>
        </form>
</body>
</html>
