<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>密碼重設驗證碼</title>
</head>
<body>
<h1>您的密碼重設驗證碼</h1>
<p>您好，</p>
<p>您請求重設密碼，以下是您的六位數驗證碼：</p>
<h2>{{ $code }}</h2>
<p>請在 15 分鐘內輸入此驗證碼以完成驗證。如果您沒有發起這個請求，請忽略此郵件。</p>
<p>謝謝，<br>{{ config('app.name') }}</p>
</body>
</html>
