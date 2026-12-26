<?php

//データ取得処理の読み込み
require_once('select.php');
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブックマークアプリ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <header>
            <h1>ブックマークアプリ</h1>
            <a href="create.php" class="button">➕新規登録</a>
        </header>

        <section>
            <h2>カテゴリー一覧</h2>
            <div class= "folders">
                <?php foreach ($categories as $name) { ?>

                        <a href="index.php?category=<?= h($name) ?>"
                            class="folder">

                            <h3><?= h($name) ?></h3>

                        </a>
                <?php } ?>

            </div>
        </section>

        <!-- ブックマーク一覧 -->
         <section>
            <div class="list-header">
            <h2>ブックマーク一覧</h2>
            <a href="index.php" class="button">全て表示</a>
            </div>

            <?php while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

                <div class="bookmark">
                    <h3><?= h($result['name']) ?></h3>
                    <p><a href="<?= h($result['url']) ?>" target="_blank"><?= h($result['url']) ?></a></p>
                    <p>カテゴリー：<?= h($result['category']) ?></p>
                    <p>コメント：<?= h($result['comment']) ?></p>
                    <p>登録日：<?= h($result['date']) ?></p>
                    <div class="bookmark-actions">
                        <form action="delete.php" method="POST">
                            <input type="hidden" name="id" value="<?= h($result['id']) ?>">
                            <button type="submit" class="delete">削除</button>
                        </form>
                        <a href="detail.php?id=<?= h($result['id']) ?>" class="detail">詳細</a>
                    </div>
                </div>
            <?php } ?>
        </section>
    </main>
    
</body>
</html>