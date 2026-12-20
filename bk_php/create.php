<?php
session_start();
require_once('function.php');
$category = $_GET['category'] ?? 'お気に入り';
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブックマーク登録</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="entry">
        <a href="index.php">← 一覧に戻る</a>
        <form action="insert.php" method="POST">
            <label>
                ブックマーク名: <input type="text" name="name" required>
            </label>
            <label>
                ブックマークURL: <input type="url" name="url" required>
            </label>
            <label>
                カテゴリー：
                <select name="category" required>
                    <?php foreach ($categories as $name) { ?>

                        <option value="<?= h($name) ?>"
                            <?= $category === $name ? 'selected' : '' ?>>

                            <?= h($name) ?>

                        </option>

                    <?php } ?>

                </select>

            </label>
            <label>
                コメント（任意）
                <textarea name="comment" rows="4"></textarea>
            </label>

            <button type="submit">登録する</button>

        </form>
    </main>

    
</body>
</html>