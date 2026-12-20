<?php
require_once('function.php');
// 1. POSTデータの取得
$name = $_POST['name'] ?? '';
$url = $_POST['url'] ?? '';
$category = $_POST['category'] ?? '';
$comment = $_POST['comment'] ?? '';

// 2. DB接続
$pdo = dbConnect();


try {

    // 3. SQL文の準備
    $sql = "INSERT INTO bookmark_table
            (name, url, category, comment, date)
            VALUES
            (:name, :url, :category, :comment, NOW())";

    $stmt = $pdo->prepare($sql);


    // 4. バインド変数の設定
    $stmt->bindValue(":name", $name, PDO::PARAM_STR);
    $stmt->bindValue(":url", $url, PDO::PARAM_STR);
    $stmt->bindValue(":category", $category, PDO::PARAM_STR);
    $stmt->bindValue(":comment", $comment, PDO::PARAM_STR);


    // 5. SQL実行
    $status = $stmt->execute();


    // 6. 実行結果の確認
    if ($status == false) {

        exit("データ登録エラー");

    } else {

        header("Location: index.php");
        exit();

    }

} catch (PDOException $e) {

    exit("データ登録エラー");

}
?>
