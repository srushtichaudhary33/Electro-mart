<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

$data = json_input();
$email = strtolower(trim((string)($data['email'] ?? '')));
$password = (string)($data['password'] ?? '');

if ($email === '' || $password === '') {
    respond(['status' => 'error', 'message' => 'Email and password required'], 422);
}

$pdo = db();
$stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    respond(['status' => 'error', 'message' => 'Invalid credentials'], 401);
}

$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['role'] = $user['role'];

respond([
    'status' => 'success',
    'message' => 'Login successful',
    'user' => ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']]
]);

