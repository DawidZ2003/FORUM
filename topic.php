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

/* ===== UŻYTKOWNIK ===== */

$user = null;

if (isset($_SESSION['user_id'])) {

    $id = (int)$_SESSION['user_id'];

    $result = $conn->query("
        SELECT * FROM users
        WHERE id = $id
    ");

    $user = $result->fetch_assoc();
}

/* ===== TEMAT ===== */

$topic = null;

if (isset($_GET['id'])) {

    $topic_id = (int)$_GET['id'];

    $stmt = $conn->prepare("
        SELECT topics.*, users.username
        FROM topics
        JOIN users ON topics.user_id = users.id
        WHERE topics.id = ?
    ");

    $stmt->bind_param("i", $topic_id);

    $stmt->execute();

    $result = $stmt->get_result();

    $topic = $result->fetch_assoc();
}

/* ===== POSTY ===== */

$posts = [];

if ($topic) {

    $stmt = $conn->prepare("
        SELECT posts.*, users.username
        FROM posts
        JOIN users ON posts.user_id = users.id
        WHERE posts.topic_id = ?
        ORDER BY posts.created_at ASC
    ");

    $stmt->bind_param("i", $topic['id']);

    $stmt->execute();

    $posts = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>

    <meta charset="UTF-8">

    <title>
        <?= $topic ? htmlspecialchars($topic['name']) : 'Temat' ?>
    </title>

    <style>

        body{
            font-family: Arial;
            background-color: #d8e6ea;
            margin: 0;
        }

        .container{
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
            background: #c9dde2;
            border: 2px solid black;
            padding: 30px;
            min-height: 700px;
        }

        .box{
            background: #dcecef;
            padding: 20px;
            border: 1px solid gray;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        h1{
            margin-top: 0;
        }

        .post{
            background: white;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
        }

        .post-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:12px;
        }

        .author{
            font-size:14px;
            color:#333;
        }

        .delete-btn{
            background:#c0392b;
            color:white;
            border:none;
            padding:6px 10px;
            border-radius:4px;
            cursor:pointer;
            font-size:12px;
        }

        .delete-btn:hover{
            background:#962d22;
        }

        a{
            color:darkblue;
            text-decoration:none;
        }

        a:hover{
            text-decoration:underline;
        }

        textarea{
            width:100%;
            height:120px;
            resize:vertical;
            padding:10px;
            box-sizing:border-box;
        }

        .btn{
            padding:10px 15px;
            background:#4c7480;
            color:white;
            border:none;
            cursor:pointer;
            border-radius:5px;
        }

        .btn:hover{
            background:#35535c;
        }

        .info{
            color:#555;
            font-size:14px;
        }

        .post small{
            display:block;
            margin-top:10px;
            font-size:12px;
        }

        .attachment-link{
            display:inline-block;
            margin-top:10px;
            padding:8px 12px;
            background:#eef4f6;
            border-radius:6px;
            border:1px solid #ccd;
        }

        .attachment-link:hover{
            background:#dde9ed;
        }

    </style>

</head>
<body>

<div class="container">

    <a href="index.php">
        ← Powrót do listy tematów
    </a>

    <br><br>

    <?php if (!$topic): ?>

        <div class="box">

            <h2>Nie znaleziono tematu</h2>

        </div>

    <?php else: ?>

        <!-- TEMAT -->

        <div class="box">

            <h1>
                <?= htmlspecialchars($topic['name']) ?>
            </h1>

            <p class="author">

                Autor:
                <?= htmlspecialchars($topic['username']) ?>

            </p>

            <p>
                <?= nl2br(htmlspecialchars($topic['content'] ?? '')) ?>
            </p>

        </div>

        <!-- POSTY -->

        <div class="box">

            <h2>Posty</h2>

            <div id="posts-container">

                <?php while ($post = $posts->fetch_assoc()): ?>

                    <div class="post">

                        <div class="post-top">

                            <strong>
                                <?= htmlspecialchars($post['username']) ?>
                            </strong>

                            <?php if($user && ($user['id'] == $post['user_id'] || !empty($_SESSION['is_admin']))): ?>

                                <button
                                    class="delete-btn"
                                    onclick="deletePost(<?= $post['id'] ?>)"
                                >
                                    Usuń
                                </button>

                            <?php endif; ?>

                        </div>

                        <p>
                            <?= nl2br(htmlspecialchars($post['content'])) ?>
                        </p>

<?php if(!empty($post['attachment'])): ?>

<?php
$file = 'uploads/' . $post['attachment'];
$ext = strtolower(pathinfo($post['attachment'], PATHINFO_EXTENSION));

$images = ['jpg','jpeg','png','gif','webp'];
$videos = ['mp4','webm','ogg'];
$audio  = ['mp3','wav'];
?>

<div style="margin-top:10px;">

<?php if(in_array($ext, $images)): ?>

    <img 
        src="<?= $file ?>" 
        style="max-width:350px; border-radius:8px;"
    >

<?php elseif(in_array($ext, $videos)): ?>

    <video controls style="max-width:400px; border-radius:8px;">
        <source src="<?= $file ?>" type="video/<?= $ext ?>">
    </video>

<?php elseif(in_array($ext, $audio)): ?>

    <audio controls>
        <source src="<?= $file ?>" type="audio/<?= $ext ?>">
    </audio>

<?php else: ?>

    <a class="attachment-link" href="<?= $file ?>" target="_blank">
        📎 Pobierz plik
    </a>

<?php endif; ?>

</div>

<?php endif; ?>

                        <small style="color:gray;">
                            <?= date("d.m.Y H:i", strtotime($post['created_at'])) ?>
                        </small>

                    </div>

                <?php endwhile; ?>

            </div>

        </div>

        <!-- FORMULARZ -->

        <?php if ($user): ?>

            <div class="box">

                <h3>Dodaj odpowiedź</h3>

                <form
                    id="post-form"
                    enctype="multipart/form-data"
                >

                    <input
                        type="hidden"
                        name="topic_id"
                        value="<?= $topic['id'] ?>"
                    >

                    <textarea
                        name="content"
                        placeholder="Napisz odpowiedź..."
                        required
                    ></textarea>

                    <br><br>

                    <input
                        type="file"
                        name="attachment"
                        accept="image/*,.pdf,.zip,.rar,.txt"
                    >

                    <br><br>

                    <button class="btn" type="submit">
                        Dodaj post
                    </button>

                </form>

            </div>

        <?php else: ?>

            <div class="box">

                <p class="info">
                    Zaloguj się, aby dodać odpowiedź.
                </p>

            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

<script>

/* ===== ELEMENTY ===== */

const form = document.getElementById("post-form");
const postsContainer = document.getElementById("posts-container");
const topicId = <?= $topic ? (int)$topic['id'] : 0 ?>;

/* ===== DODAWANIE POSTA ===== */

if (form) {

    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        const btn = form.querySelector("button");

        // 🔥 UX: blokada przycisku + loading
        btn.disabled = true;
        btn.innerText = "Wysyłanie...";

        const formData = new FormData(form);

        try {

            const response = await fetch("dodaj_post.php", {
                method: "POST",
                body: formData
            });

            const result = await response.text();

        if (result.trim() === "OK") {
        
            form.reset();
            loadPosts();
        
        } else {
        
            alert(result);
        
            // 🔥 CZYSZCZENIE TEKSTU NAWET PRZY WULGARYZMIE
            const textarea = form.querySelector("textarea");
            textarea.value = "";
        
        }

        } catch (error) {

            alert("Błąd połączenia z serwerem");

        } finally {

            // 🔥 zawsze odblokuj
            btn.disabled = false;
            btn.innerText = "Dodaj post";

        }
    });
}

/* ===== ŁADOWANIE POSTÓW ===== */

async function loadPosts() {

    try {

        const response = await fetch("pobierz_posty.php?id=" + topicId);

        const html = await response.text();

        postsContainer.innerHTML = html;

    } catch (error) {

        console.log(error);

    }
}

/* ===== USUWANIE POSTA ===== */

async function deletePost(postId) {

    if (!confirm("Usunąć post?")) return;

    try {

        const response = await fetch("usun_post.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "post_id=" + postId
        });

        const result = await response.text();

        if (result.trim() === "OK") {
            loadPosts();
        } else {
            alert(result);
        }

    } catch (error) {
        alert("Błąd połączenia");
    }
}

/* ===== AUTO ODSWIEŻANIE ===== */

setInterval(loadPosts, 2000);

</script>

</body>
</html>