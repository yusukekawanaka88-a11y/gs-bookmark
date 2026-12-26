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

<form action="update.php" method="post">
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
    <button type="submit">更新</button>
</form>


