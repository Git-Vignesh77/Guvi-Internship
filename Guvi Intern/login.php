<?php
require_once "db.php";
// POST: email, password
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) {
    echo json_encode(['status'=>'error','message'=>'All fields required']);
    exit;
}

$stmt = $conn->prepare("SELECT id, password, name FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($id, $hash, $name);
if ($stmt->fetch()) {
    if (password_verify($password, $hash)) {
        // generate token
        $token = bin2hex(random_bytes(32));
        $ttl = 60 * 60 * 24; // 24 hours
        // store in Redis: key "session:{token}" => user_id
        if (isset($redis)) {
            $redisKey = "session:" . $token;
            $redis->set($redisKey, (int)$id);
            $redis->expire($redisKey, $ttl);
        }
        echo json_encode(['status'=>'success','message'=>'Login success','token'=>$token]);
    } else {
        echo json_encode(['status'=>'error','message'=>'Invalid credentials']);
    }
} else {
    echo json_encode(['status'=>'error','message'=>'Invalid credentials']);
}
$stmt->close();
