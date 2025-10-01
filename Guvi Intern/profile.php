<?php
require_once "db.php";

// read token from header X-Auth-Token
$headers = getallheaders();
$token = $headers['X-Auth-Token'] ?? $_GET['token'] ?? null;

if (!$token) {
    echo json_encode(['status'=>'error','message'=>'Unauthorized']);
    exit;
}

$redisKey = "session:" . $token;
$user_id = null;
if (isset($redis)) {
    $user_id = $redis->get($redisKey);
}

if (!$user_id) {
    echo json_encode(['status'=>'error','message'=>'Session invalid or expired']);
    exit;
}

$user_id = (int)$user_id;

// GET: return user info (MySQL + Mongo profile)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // fetch from MySQL
    $stmt = $conn->prepare("SELECT id, name, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($id, $name, $email);
    $stmt->fetch();
    $stmt->close();

    // fetch from Mongo
    $profile = $profilesCollection->findOne(['user_id' => $user_id]);
    $profileArr = null;
    if ($profile !== null) {
        $p = (array)$profile;
        // convert nested BSON documents to arrays where applicable
        $profileArr = isset($p['profile']) ? (array)$p['profile'] : [];
    }

    echo json_encode(['status'=>'success','data'=>[
        'id'=>$id,
        'name'=>$name,
        'email'=>$email,
        'profile'=>$profileArr
    ]]);
    exit;
}

// POST: update profile (name, age, dob, contact)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age  = isset($_POST['age']) ? intval($_POST['age']) : null;
    $dob  = trim($_POST['dob'] ?? '');
    $contact = trim($_POST['contact'] ?? '');

    // Update user name in MySQL
    if ($name) {
        $u = $conn->prepare("UPDATE users SET name = ? WHERE id = ?");
        $u->bind_param("si", $name, $user_id);
        $u->execute();
        $u->close();
    }

    // Upsert profile in Mongo
    $profileData = [
        'age' => $age ?: null,
        'dob' => $dob ?: null,
        'contact' => $contact ?: null
    ];
    try {
        $profilesCollection->updateOne(
            ['user_id' => $user_id],
            ['$set' => ['profile' => $profileData, 'name' => $name]],
            ['upsert' => true]
        );
    } catch (Exception $e) {
        echo json_encode(['status'=>'error','message'=>'Failed to update profile']);
        exit;
    }

    echo json_encode(['status'=>'success','message'=>'Profile updated']);
    exit;
}
