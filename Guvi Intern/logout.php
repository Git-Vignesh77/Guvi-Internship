<?php
require_once "db.php";
$headers = getallheaders();
$token = $headers['X-Auth-Token'] ?? $_POST['token'] ?? null;
if (!$token) {
    echo json_encode(['status'=>'error','message'=>'Missing token']);
    exit;
}
$redisKey = "session:" . $token;
if (isset($redis)) {
    $redis->del($redisKey);
}
echo json_encode(['status'=>'success','message'=>'Logged out']);
