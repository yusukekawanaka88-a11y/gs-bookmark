<?php

// 共通関数の読み込み
require_once __DIR__ . '/function.php';


// 1. DB接続
$pdo = dbConnect();


// 2. カテゴリーの取得
$category = $_GET['category'] ?? '';

if (!in_array($category, $categories, true)) {
    $category = '';
}


try {

    // 3. SQL文の準備
    if ($category === '') {

        // 全件取得
        $sql = "SELECT * FROM bookmark_table
                ORDER BY id DESC";

        $stmt = $pdo->prepare($sql);

    } else {

        // カテゴリーごとに取得
        $sql = "SELECT * FROM bookmark_table
                WHERE category = :category
                ORDER BY id DESC";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(
            ":category",
            $category,
            PDO::PARAM_STR
        );

    }


    // 4. SQL実行
    $status = $stmt->execute();


    // 5. 実行結果の確認
    if ($status == false) {

        exit("データ取得エラー");

    }

} catch (PDOException $e) {

    exit("データ取得エラー");

}
?>