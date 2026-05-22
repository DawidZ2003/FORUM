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

$user_id = $_SESSION['user_id'] ?? 0;
$is_admin = !empty($_SESSION['is_admin']);

$topic_id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT posts.*, users.username
    FROM posts
    JOIN users ON posts.user_id = users.id
    WHERE posts.topic_id = ?
    ORDER BY posts.created_at ASC
");

$stmt->bind_param("i", $topic_id);
$stmt->execute();

$posts = $stmt->get_result();

while ($post = $posts->fetch_assoc()) {

    echo '
    <div class="post">

        <div class="post-top">

            <strong>' . htmlspecialchars($post['username']) . '</strong>
    ';

    // ===== USUWANIE (AUTHOR + ADMIN) =====
    if ($user_id == $post['user_id'] || $is_admin) {
        echo '
            <button class="delete-btn" onclick="deletePost(' . $post['id'] . ')">
                Usuń
            </button>
        ';
    }

    echo '
        </div>

        <p>' . nl2br(htmlspecialchars($post['content'])) . '</p>
    ';

    /* ===== ZAŁĄCZNIK ===== */

    if (!empty($post['attachment'])) {

        $file = 'uploads/' . $post['attachment'];
        $ext = strtolower(pathinfo($post['attachment'], PATHINFO_EXTENSION));

        $images = ['jpg','jpeg','png','gif','webp'];
        $videos = ['mp4','webm','ogg'];
        $audio  = ['mp3','wav'];

        echo '<div style="margin-top:10px;">';

        if (in_array($ext, $images)) {

            echo '<img src="'.$file.'" style="max-width:350px; border-radius:8px;">';

        } elseif (in_array($ext, $videos)) {

            echo '
            <video controls style="max-width:400px; border-radius:8px;">
                <source src="'.$file.'" type="video/'.$ext.'">
            </video>';

        } elseif (in_array($ext, $audio)) {

            echo '
            <audio controls>
                <source src="'.$file.'" type="audio/'.$ext.'">
            </audio>';

        } else {

            echo '
            <a class="attachment-link" href="'.$file.'" target="_blank">
                📎 Pobierz plik
            </a>';
        }

        echo '</div>';
    }

    echo '

        <small style="color:gray;">
            ' . date("d.m.Y H:i", strtotime($post['created_at'])) . '
        </small>

    </div>
    ';
}

$conn->close();
?>