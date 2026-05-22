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

/* ===== USER ===== */

$user = null;
$is_admin = !empty($_SESSION['is_admin']);

if (isset($_SESSION['user_id'])) {

    $id = (int)$_SESSION['user_id'];

    $result = $conn->query("SELECT * FROM users WHERE id = $id");
    $user = $result->fetch_assoc();
}

/* ===== TEMATY ===== */

$sql = "SELECT topics.*, users.username
        FROM topics
        JOIN users ON topics.user_id = users.id
        ORDER BY created_at DESC";

$topics = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Forum dyskusyjne</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #d8e6ea;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 1600px;
            margin: 30px auto;
            border: 2px solid black;
            background-color: #c9dde2;
            display: flex;
            min-height: 750px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }

        .left-panel {
            width: 300px;
            border-right: 2px solid black;
            padding: 25px;
            background-color: #bdd4da;
        }

        .right-panel {
            flex: 1;
            padding: 40px;
            background-color: #dcecef;
        }

        h1, h2 {
            margin-top: 0;
        }

        .topic {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid gray;
        }

        .topic a {
            text-decoration: none;
            color: darkblue;
            font-weight: bold;
            font-size: 22px;
        }

        .topic a:hover {
            text-decoration: underline;
        }

        .auth-box {
            margin-top: 40px;
        }

        .auth-box a {
            display: block;
            margin-top: 10px;
            padding: 12px;
            background-color: #4c7480;
            color: white;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }

        .auth-box a:hover {
            background-color: #35535c;
        }

        .welcome {
            background-color: white;
            padding: 15px;
            border: 1px solid gray;
            border-radius: 5px;
        }

        .info-box {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid gray;
            line-height: 1.7;
        }

        .delete-btn {
            margin-top: 8px;
            background: red;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: darkred;
        }

        .admin-link {
            background-color: #8b0000 !important;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="left-panel">

        <h2>Tematy forum</h2>

        <?php while($topic = $topics->fetch_assoc()): ?>

            <div class="topic">

                <a href="topic.php?id=<?= $topic['id'] ?>">
                    <?= htmlspecialchars($topic['name']) ?>
                </a>

                <br>

                <small>
                    Autor: <?= htmlspecialchars($topic['username']) ?>
                </small>

                <?php if($is_admin): ?>
                    <form method="POST" action="usun_temat.php">
                        <input type="hidden" name="topic_id" value="<?= $topic['id'] ?>">
                        <button class="delete-btn" type="submit">
                            Usuń temat
                        </button>
                    </form>
                <?php endif; ?>

            </div>

        <?php endwhile; ?>

        <?php if ($user): ?>

            <div class="auth-box">

                <div class="welcome">
                    Zalogowano jako:<br><br>
                    <strong><?= htmlspecialchars($user['username']) ?></strong>
                </div>

                <a href="temat.php">Dodaj nowy temat</a>

                <?php if ($is_admin): ?>
                    <a href="zarzadzanie_uzytkownikami.php" class="admin-link">
                        Zarządzanie użytkownikami
                    </a>
                <?php endif; ?>

                <a href="wyloguj.php">Wyloguj</a>

            </div>

        <?php else: ?>

            <div class="auth-box">
                <a href="logowanie.php">Logowanie</a>
                <a href="rejestracja.php">Rejestracja</a>
            </div>

        <?php endif; ?>

    </div>

    <div class="right-panel">

        <div class="info-box">

            <?php if(isset($_SESSION['loggedin'])): ?>

                <h1>Witaj na forum 👋</h1>
                <p>Jesteś zalogowany i możesz tworzyć tematy oraz dyskusje.</p>

            <?php else: ?>

                <h1>Forum dyskusyjne</h1>
                <p>Goście mogą przeglądać tematy, ale nie dodają treści.</p>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>