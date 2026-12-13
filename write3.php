<?php
date_default_timezone_set('Asia/Tokyo');   // 日時を日本時間で記録

// 入力値を受け取る（未入力でもエラーにならないよう ?? '' を付ける）
$name   = trim($_POST['name']   ?? '');
$email  = trim($_POST['email']  ?? '');
$rating = (int)($_POST['rating'] ?? 0);
$age    = $_POST['age']    ?? '';
$source = $_POST['source'] ?? [];   // チェックボックスは配列で届く
$memo   = trim($_POST['memo']   ?? '');

// サーバー側でも最低限チェック（HTMLのrequiredは簡単に外せるため）
if ($name === '' || $email === '' || $rating < 1 || $rating > 5 || $age === '') {
    exit('必須項目が入力されていません。<a href="index3.php">戻る</a>');
}

// 1行分のデータ（配列）。複数選択は「/」でつないで1列に入れる
$row = [
    date('Y-m-d H:i:s'),
    $name,
    $email,
    $rating,
    $age,
    implode('/', (array)$source),
    $memo,
];

// fputcsv を使うと、備考にカンマや改行が入っても列がずれない
if (!is_dir('data')) {
    mkdir('data');            // dataフォルダが無ければ作る
}
$file = fopen('data/data.csv', 'a');
flock($file, LOCK_EX);        // 同時に書き込まれても壊れないようロック
fputcsv($file, $row);
flock($file, LOCK_UN);
fclose($file);

header('Location: read3.php');
exit;
