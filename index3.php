<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アンケート入力</title>
    <style>
        body { font-family: sans-serif; max-width: 560px; margin: 40px auto; padding: 0 16px; color: #333; }
        h1 { font-size: 22px; }
        .q { margin-bottom: 20px; }
        .q > label, .q > p { display: block; font-weight: bold; margin: 0 0 6px; }
        input[type=text], input[type=email], select, textarea { width: 100%; padding: 8px; box-sizing: border-box; font-size: 15px; }
        /* ★評価（右から並べて、選んだ星より左側を黄色にする） */
        .stars { display: inline-flex; flex-direction: row-reverse; }
        .stars input { display: none; }
        .stars label { font-size: 32px; color: #ccc; cursor: pointer; }
        .stars input:checked ~ label,
        .stars label:hover, .stars label:hover ~ label { color: #f5a623; }
        button { padding: 10px 28px; font-size: 16px; cursor: pointer; }
        a { display: inline-block; margin-top: 16px; }
    </style>
</head>
<body>
    <h1>サービス利用アンケート</h1>

    <form action="write3.php" method="post">
        <div class="q">
            <label for="name">名前（必須）</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="q">
            <label for="email">Email（必須）</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="q">
            <p>Q1. 総合満足度（必須）</p>
            <div class="stars">
                <input type="radio" id="s5" name="rating" value="5" required><label for="s5">★</label>
                <input type="radio" id="s4" name="rating" value="4"><label for="s4">★</label>
                <input type="radio" id="s3" name="rating" value="3"><label for="s3">★</label>
                <input type="radio" id="s2" name="rating" value="2"><label for="s2">★</label>
                <input type="radio" id="s1" name="rating" value="1"><label for="s1">★</label>
            </div>
        </div>

        <div class="q">
            <label for="age">Q2. 年代（必須）</label>
            <select id="age" name="age" required>
                <option value="">選択してください</option>
                <option>10代</option>
                <option>20代</option>
                <option>30代</option>
                <option>40代</option>
                <option>50代以上</option>
            </select>
        </div>

        <div class="q">
            <p>Q3. どこで知りましたか？（複数選択可）</p>
            <label><input type="checkbox" name="source[]" value="検索"> 検索</label>
            <label><input type="checkbox" name="source[]" value="SNS"> SNS</label>
            <label><input type="checkbox" name="source[]" value="知人の紹介"> 知人の紹介</label>
            <label><input type="checkbox" name="source[]" value="広告"> 広告</label>
        </div>

        <div class="q">
            <label for="memo">Q4. ご意見・ご要望</label>
            <textarea id="memo" name="memo" rows="6"></textarea>
        </div>

        <button type="submit">送信</button>
    </form>

    <a href="read3.php">集計結果を見る</a>
</body>
</html>
