<?php
session_start();

$conn = new mysqli(
    "127.0.0.1",
    "dm81079_z17",
    "Dawidek7003#",
    "dm81079_z17"
);

if ($conn->connect_error) {
    die("Błąd połączenia z bazą: " . $conn->connect_error);
}

$conn->set_charset("utf8");

/* ===== ONLY ADMIN ===== */
if (empty($_SESSION['is_admin'])) {
    die("Brak dostępu.");
}

$adminId = (int)$_SESSION['user_id'];

/* ===== BAN USER ===== */
if (isset($_GET['ban_id'])) {

    $id = (int)$_GET['ban_id'];

    $conn->query("UPDATE users SET banned = 1 WHERE id = $id");

    header("Location: zarzadzanie_uzytkownikami.php");
    exit;
}

/* ===== UNBAN USER + CLEAN DATA ===== */
if (isset($_GET['unban_id'])) {

    $id = (int)$_GET['unban_id'];

    // odblokowanie usera
    $conn->query("UPDATE users SET banned = 0 WHERE id = $id");

    // czyszczenie ostrzeżeń
    $conn->query("DELETE FROM user_warnings WHERE user_id = $id");

    header("Location: zarzadzanie_uzytkownikami.php");
    exit;
}

/* ===== USERS (bez admina) ===== */
$users = $conn->query("
    SELECT * 
    FROM users 
    WHERE id != $adminId
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zarządzanie użytkownikami</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #d8e6ea;
            margin: 0;
            padding: 30px;
        }

        .box {
            max-width: 1000px;
            margin: auto;
            background: #c9dde2;
            padding: 20px;
            border: 2px solid black;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid gray;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #4c7480;
            color: white;
        }

        a.button {
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            display: inline-block;
        }

        .ban {
            background: red;
        }

        .unban {
            background: green;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            padding: 10px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="box">

    <a class="back" href="index.php">← Powrót na forum</a>

    <h1>Zarządzanie użytkownikami</h1>

    <table>
        <tr>
            <th>Login</th>
            <th>Status</th>
            <th>Akcja</th>
        </tr>

        <?php while($u = $users->fetch_assoc()): ?>

            <tr>
                <td><?= htmlspecialchars($u['username']) ?></td>

                <td>
                    <?= $u['banned'] ? "🔴 ZBANOWANY" : "🟢 AKTYWNY" ?>
                </td>

                <td>

                    <?php if ($u['banned']): ?>
                        <a class="button unban" href="?unban_id=<?= $u['id'] ?>">
                            Odbanuj
                        </a>
                    <?php else: ?>
                        <a class="button ban" href="?ban_id=<?= $u['id'] ?>">
                            Zbanuj
                        </a>
                    <?php endif; ?>

                </td>
            </tr>

        <?php endwhile; ?>

    </table>

</div>

</body>
</html>