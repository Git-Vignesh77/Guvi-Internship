<?php
require_once "db.php";

// Expect POST: name, email, password
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$name || !$email || !$password) {
    echo json_encode(['status'=>'error','message'=>'All fields required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status'=>'error','message'=>'Invalid email']);
    exit;
}

// check existing
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(['status'=>'error','message'=>'Email already registered']);
    exit;
}
$stmt->close();

// insert
$hashed = password_hash($password, PASSWORD_BCRYPT);
$ins = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$ins->bind_param("sss", $name, $email, $hashed);
if ($ins->execute()) {
    $user_id = $ins->insert_id;
    // create empty profile doc in Mongo
    try {
        $profilesCollection->insertOne([
            'user_id' => (int)$user_id,
            'name' => $name,
            'email' => $email,
            'profile' => new MongoDB\BSON\Document([])
        ]);
    } catch (Exception $e) {
        // ignore for now (still success); in prod, handle properly
    }

    echo json_encode(['status'=>'success','message'=>'Registered']);
} else {
    echo json_encode(['status'=>'error','message'=>'Registration failed']);
}
