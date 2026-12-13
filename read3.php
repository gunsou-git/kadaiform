<?php
// 画面に出す文字は必ずエスケープ（<script>などを入力されても実行されないように）
function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$rows = [];
$path = 'data/data.csv';
if (file_exists($path)) {
    $file = fopen($path, 'r');
    while (($line = fgetcsv($file)) !== false) {
        if (count($line) >= 7) {
            $rows[] = $line;
        }
    }
    fclose($file);
}

// ---- 集計 ----
$count = count($rows);
$starCount = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
$ageCount = ['10代' => 0, '20代' => 0, '30代' => 0, '40代' => 0, '50代以上' => 0];
$sourceCount = ['検索' => 0, 'SNS' => 0, '知人の紹介' => 0, '広告' => 0];

foreach ($rows as $r) {
    $starCount[(int)$r[3]]++;
    if (isset($ageCount[$r[4]])) $ageCount[$r[4]]++;
    foreach (explode('/', $r[5]) as $s) {
        if (isset($sourceCount[$s])) $sourceCount[$s]++;
    }
}

$avg = $count > 0 ? array_sum(array_column($rows, 3)) / $count : 0;

function stars($n) {
    return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アンケート集計</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: sans-serif; max-width: 1000px; margin: 40px auto; padding: 0 16px; color: #333; }
        .summary { display: flex; gap: 32px; align-items: center; margin-bottom: 24px; }
        .avg { font-size: 40px; font-weight: bold; }
        .star { color: #f5a623; }
        .bar-row { display: flex; align-items: center; gap: 8px; font-size: 14px; }
        .bar { width: 200px; height: 12px; background: #eee; border-radius: 6px; overflow: hidden; }
        .bar span { display: block; height: 100%; background: #f5a623; }
        .charts { display: flex; gap: 24px; flex-wrap: wrap; margin-bottom: 32px; }
        .charts > div { width: 300px; }
        table { border-collapse: collapse; width: 100%; font-size: 14px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #f3f3f3; }
        td.memo { white-space: pre-wrap; }
    </style>
</head>
<body>
    <h1>アンケート集計結果（<?= $count ?>件）</h1>

    <!-- Amazon風：平均の★と、★ごとの割合バー -->
    <div class="summary">
        <div>
            <div class="avg"><?= number_format($avg, 1) ?></div>
            <div class="star"><?= stars((int)round($avg)) ?></div>
        </div>
        <div>
            <?php for ($i = 5; $i >= 1; $i--):
                $pct = $count > 0 ? round($starCount[$i] / $count * 100) : 0; ?>
                <div class="bar-row">
                    <span>星<?= $i ?></span>
                    <div class="bar"><span style="width: <?= $pct ?>%"></span></div>
                    <span><?= $pct ?>%</span>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- グラフ -->
    <div class="charts">
        <div><canvas id="ageChart"></canvas></div>
        <div><canvas id="sourceChart"></canvas></div>
    </div>

    <!-- 一覧表 -->
    <table>
        <tr>
            <th>日時</th><th>名前</th><th>Email</th><th>満足度</th>
            <th>年代</th><th>知ったきっかけ</th><th>ご意見</th>
        </tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= h($r[0]) ?></td>
            <td><?= h($r[1]) ?></td>
            <td><?= h($r[2]) ?></td>
            <td class="star"><?= stars((int)$r[3]) ?></td>
            <td><?= h($r[4]) ?></td>
            <td><?= h($r[5]) ?></td>
            <td class="memo"><?= h($r[6]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="index3.php">アンケート入力に戻る</a></p>

    <script>
        // PHPで集計した値を json_encode でJSに渡す
        const ageData = <?= json_encode($ageCount, JSON_UNESCAPED_UNICODE) ?>;
        const sourceData = <?= json_encode($sourceCount, JSON_UNESCAPED_UNICODE) ?>;

        new Chart(document.getElementById('ageChart'), {
            type: 'pie',
            data: {
                labels: Object.keys(ageData),
                datasets: [{ data: Object.values(ageData) }]
            },
            options: { plugins: { title: { display: true, text: '年代' } } }
        });

        new Chart(document.getElementById('sourceChart'), {
            type: 'bar',
            data: {
                labels: Object.keys(sourceData),
                datasets: [{ label: '人数', data: Object.values(sourceData), backgroundColor: '#4a90d9' }]
            },
            options: {
                plugins: { title: { display: true, text: '知ったきっかけ（複数回答）' }, legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    </script>
</body>
</html>
