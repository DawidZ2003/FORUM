<?php
session_start();

$conn = new mysqli(
    "127.0.0.1",
    "dm81079_z17",
    "Dawidek7003#",
    "dm81079_z17"
);

if ($conn->connect_error) {
    exit("Błąd połączenia z bazą");
}

$conn->set_charset("utf8");

require_once "wulgaryzmy.php";

/* ===== USER CHECK ===== */

if (!isset($_SESSION['user_id'])) {
    exit("Musisz być zalogowany");
}

$user_id = (int)$_SESSION['user_id'];
$topic_id = (int)$_POST['topic_id'];
$content  = trim($_POST['content']);

/* ===== USER DATA ===== */

$stmt = $conn->prepare("SELECT banned, username FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    exit("Użytkownik nie istnieje");
}

if ((int)$user['banned'] === 1) {
    exit("Zostałeś zbanowany");
}

$username = $user['username'];

/* ===== VALIDATION ===== */

if (empty($content)) {
    exit("Treść jest pusta");
}

/* ===== ATTACHMENT ===== */

$attachment = null;

if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === 0) {

    $allowed = ['jpg','jpeg','png','gif','webp','mp4','webm','mp3','wav','pdf','zip','rar'];

    $fileName = $_FILES['attachment']['name'];
    $tmpName  = $_FILES['attachment']['tmp_name'];
    $ext      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        exit("Niedozwolony plik");
    }

    if ($_FILES['attachment']['size'] > 5 * 1024 * 1024) {
        exit("Plik za duży");
    }

    $newName = uniqid() . "_" . time() . "." . $ext;

    if (!is_dir("uploads/")) {
        mkdir("uploads/", 0777, true);
    }

    move_uploaded_file($tmpName, "uploads/" . $newName);

    $attachment = $newName;
}

/* =========================================================
   🚨 NIEBEZPIECZNE LINKI (domains.txt)
========================================================= */

function load_bad_domains($file) {
    if (!file_exists($file)) return [];

    return array_map(function($line){
        return trim(strtolower($line));
    }, file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
}

function contains_bad_link($text, $domains) {
    $text = strtolower($text);

    foreach ($domains as $domain) {
        if ($domain && strpos($text, $domain) !== false) {
            return $domain;
        }
    }

    return false;
}

$bad_domains = load_bad_domains("domains.txt");

$date = date("Y-m-d H:i");

/* ===== PODMIANA NIEBEZPIECZNYCH LINKÓW ===== */

foreach ($bad_domains as $domain) {
    if (!empty($domain)) {
        $replacement = "[". $date . " Usunięto niebezpieczny link]";
        $content = str_ireplace($domain, $replacement, $content);
    }
}

/* =========================================================
   🚨 WULGARYZMY
========================================================= */

if (contains_badwords($content, $wulgaryzmy_pl)) {

    $q = $conn->prepare("SELECT count FROM user_warnings WHERE user_id=?");
    $q->bind_param("i", $user_id);
    $q->execute();
    $warn = $q->get_result()->fetch_assoc();

    if ($warn) {

        $count = (int)$warn['count'] + 1;

        $upd = $conn->prepare("
            UPDATE user_warnings
            SET count=?
            WHERE user_id=?
        ");

        $upd->bind_param("ii", $count, $user_id);
        $upd->execute();

    } else {

        $count = 1;

        $ins = $conn->prepare("
            INSERT INTO user_warnings(user_id, count)
            VALUES (?, 1)
        ");

        $ins->bind_param("i", $user_id);
        $ins->execute();
    }

    $date = date("Y-m-d H:i");

    if ($count == 1) {

        $system_message =
"$date Usunięto post użytkownika $username, ze względu na użyty wulgaryzm.

Jest to oficjalne ostrzeżenie dla użytkownika $username.";

    } else {

        $system_message =
"$date Usunięto post użytkownika $username, ze względu na użyty wulgaryzm.

Użytkownik $username został zbanowany.";

        $ban = $conn->prepare("
            UPDATE users
            SET banned=1
            WHERE id=?
        ");

        $ban->bind_param("i", $user_id);
        $ban->execute();
    }

    $admin_id = 1;

    $insert = $conn->prepare("
        INSERT INTO posts(topic_id, user_id, content, attachment)
        VALUES (?, ?, ?, ?)
    ");

    $null = null;

    $insert->bind_param("iiss", $topic_id, $admin_id, $system_message, $null);
    $insert->execute();

    exit("Treść zablokowana");
}

/* =========================================================
   NORMAL POST
========================================================= */

$stmt = $conn->prepare("
    INSERT INTO posts(topic_id, user_id, content, attachment)
    VALUES (?, ?, ?, ?)
");

$stmt->bind_param(
    "iiss",
    $topic_id,
    $user_id,
    $content,
    $attachment
);

if ($stmt->execute()) {
    echo "OK";
} else {
    echo "Błąd zapisu";
}
?>