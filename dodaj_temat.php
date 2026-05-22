
<?php
session_start();
/*
    POŁĄCZENIE Z BD
*/
$conn = new mysqli(
    "127.0.0.1",
    "dm81079_z17",
    "Dawidek7003#",
    "dm81079_z17"
);

if ($conn->connect_error) {
    die("Błąd połączenia: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");


/*
    SPRAWDZENIE SESJI
*/
if (!isset($_SESSION['loggedin'])) {
    header("index.php");
}


/*
    DODAWANIE TEMATU
*/
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $user_id = $_SESSION['user_id'];


    $stmt = $conn->prepare("
        INSERT INTO topics (user_id, name)
        VALUES (?, ?)
    ");

    $stmt->bind_param("is", $user_id, $name);

    if ($stmt->execute()) {

        header("Location: index.php");
        exit;

    } else {

        echo "Błąd podczas dodawania.";

    }

    $stmt->close();
}
?>