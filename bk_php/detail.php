<?php
//データ取得
$id = $_GET['id'];

//共通関数の読み込み
require_once __DIR__ . '/function.php';

//DB接続
$pdo = dbConnect();

//SQL文の準備
$stmt = $pdo->prepare("SELECT * FROM bookmark_table WHERE id = :id");
//値のバインド
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

//SQL実行
$status = $stmt->execute();

//1件取得
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$result) {
    exit('データが見つかりません');
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブックマーク詳細</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="detail-page">

    <a href="index.php" class="back-link">← 一覧に戻る</a>
    <form action="update.php" method="post" class="detail-form">
        <input type="hidden" name="id" value="<?= h($result['id']) ?>">
        <label for="name">名前</label>
        <input type="text" name="name" id="name" value="<?= h($result['name']) ?>" required>
        <label for="url">URL</label>
        <input type="url" name="url" id="url" value="<?= h($result['url']) ?>" required>
        <label for="category">カテゴリー</label>
        <select name="category" id="category">
            <?php foreach ($categories as $name) { ?>
                <option value="<?= h($name) ?>" <?= $result['category'] === $name ? 'selected' : '' ?>>
                    <?= h($name) ?>
                </option>
            <?php } ?>
        </select>
        <label for="comment">コメント</label>
        <textarea name="comment" id="comment"><?= h($result['comment']) ?></textarea>
        <button type="submit" class="update-btn">更新する</button>
    </form>
</main>

</body>
</html>


