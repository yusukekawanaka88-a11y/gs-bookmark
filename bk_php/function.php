<?php
// 1. カテゴリーの設定
$categories = [
    'お気に入り',
    '仕事',
    'プライベート',
    'その他'
];
//XSS対策
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, "UTF-8");
}
// DB接続
function dbConnect()
{
// データベースの接続情報をconfig.phpから読み込む
    require('config.php');

// データベースへの接続
    try {
        $server_info = 'mysql:dbname=' . $db_name
            . ';charset=utf8mb4;host=' . $db_host;

        $pdo = new PDO($server_info, $db_id, $db_pw);

        return $pdo;

        } catch (PDOException $e) {
        exit('DB Connection Error');
    }
}