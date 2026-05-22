<?php
session_start();

$conn = new mysqli(
    "127.0.0.1",
    "dm81079_z17",
    "Dawidek7003#",
    "dm81079_z17"
);

if ($conn->connect_error) {
    exit("Błąd połączenia");
}

$conn->set_charset("utf8");

if (empty($_SESSION['is_admin'])) {
    exit("Brak uprawnień");
}

if (!isset($_POST['topic_id'])) {
    exit("Brak danych");
}

$topic_id = (int)$_POST['topic_id'];

/* ===== USUWANIE POSTÓW W TEMACIE ===== */
$stmt = $conn->prepare("DELETE FROM posts WHERE topic_id = ?");
$stmt->bind_param("i", $topic_id);
$stmt->execute();

/* ===== USUWANIE TEMATU ===== */
$stmt = $conn->prepare("DELETE FROM topics WHERE id = ?");
$stmt->bind_param("i", $topic_id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    echo "Błąd usuwania tematu";
}
?>