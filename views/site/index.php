<?php
$this->context->layout = false;
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REST API «Инвентаризация»</title>
    <style>
        body {
            background: #121212;
            color: #e0e0e0;
            font-family: 'Consolas', 'Courier New', monospace;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .box {
            background: #1e1e1e;
            border: 1px solid #333;
            border-radius: 6px;
            padding: 24px 32px;
            max-width: 480px;
            width: 100%;
            line-height: 1.8;
            font-size: 14px;
        }

        .title {
            color: #fff;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .ok {
            color: #4caf50;
        }

        .muted {
            color: #888;
        }

        a {
            color: #64b5f6;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="box">
        <div class="title">REST API «Инвентаризация»</div>
        <div>Status: <span class="ok">200 OK (running)</span></div>
        <div>Project: REST API «Инвентаризация»</div>
        <div>Stack: Yii <?= Yii::getVersion() ?> / PHP <?= PHP_VERSION ?></div>
        <div>Public test: <a href="/api/doctors" target="_blank">/api/doctors</a></div>
        <div class="muted" style="margin-top: 12px;">Use Bearer token for protected endpoints.</div>
    </div>
</body>

</html>