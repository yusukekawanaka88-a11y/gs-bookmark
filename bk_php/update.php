<?php
//POSTデータの取得
$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$url = $_POST['url'] ?? '';
$category = $_POST['category'] ?? '';
$comment = $_POST['comment'] ?? '';

//共通関数の読み込み
require_once __DIR__ . '/function.php';
//DB接続
$pdo = dbConnect(); 

//UPDATE文の準備
$stmt = $pdo->prepare("UPDATE bookmark_table SET name = :name, url = :url, category = :category, comment = :comment WHERE id = :id");
//値のバインド
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':category', $category, PDO::PARAM_STR);
$stmt->bindValue(':comment', $comment, PDO::PARAM_STR);

//SQL実行
if ($stmt->execute()) {
    header("Location: index.php");
    exit();

}
?>
