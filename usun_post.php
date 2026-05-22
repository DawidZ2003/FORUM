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

/* ===== SPRAWDZENIE LOGOWANIA ===== */

if (!isset($_SESSION['user_id'])) {
    exit("Brak logowania");
}

/* ===== SPRAWDZENIE DANYCH ===== */

if (!isset($_POST['post_id'])) {
    exit("Brak danych");
}

$user_id = (int)$_SESSION['user_id'];
$post_id = (int)$_POST['post_id'];

$is_admin = !empty($_SESSION['is_admin']);

/* ===== POBRANIE POSTA ===== */

$stmt = $conn->prepare("
    SELECT *
    FROM posts
    WHERE id = ?
");

$stmt->bind_param("i", $post_id);
$stmt->execute();

$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
    exit("Post nie istnieje");
}

/* ===== UPRAWNIENIA ===== */

if (!$is_admin && $post['user_id'] != $user_id) {
    exit("Brak uprawnień");
}

/* ===== USUWANIE ZAŁĄCZNIKA ===== */

if (!empty($post['attachment'])) {

    $file = "uploads/" . $post['attachment'];

    if (file_exists($file)) {
        unlink($file);
    }
}

/* ===== USUWANIE POSTA ===== */

$stmt = $conn->prepare("
    DELETE FROM posts
    WHERE id = ?
");

$stmt->bind_param("i", $post_id);

if ($stmt->execute()) {
    echo "OK";
} else {
    echo "Błąd usuwania";
}

$conn->close();
?>