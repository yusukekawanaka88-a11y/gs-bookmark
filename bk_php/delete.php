<?php
//POSTからID取得
$id = $_POST['id'] ?? '';

//DB接続
require_once __DIR__ . '/function.php';
$pdo = dbConnect(); 

//DELETE文の準備
$stmt = $pdo->prepare("DELETE FROM bookmark_table WHERE id = :id");
//値のバインド
$stmt->bindValue(':id', $id, PDO::PARAM_INT);   

//SQL実行
if ($stmt->execute()===false) {
    exit('削除に失敗しました');
} else {
    header("Location: index.php");
    exit();
}
?>
