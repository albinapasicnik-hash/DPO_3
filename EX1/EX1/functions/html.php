<!DOCTYPE html>
<html>
<head>
    <title>Конвертер ссылок</title>
    <meta charset="utf-8">
</head>
<body>
    <div class="container">
        <h1> Конвертер ссылок</h1>
        
        <div class="primer">
            <strong>Примеры старых ссылок:</strong><br>
            <code>http://asozd.duma.gov.ru/main.nsf/(Spravka)?OpenAgent&RN=123456&12345</code><br>
            <code>http://asozd.duma.gov.ru/main.nsf/(Spravka)?OpenAgent&RN=123-456&789</code><br>
        </div>
        
        <form method="post">
            <label>Вставь ссылку</label>
            <input type="text" name="ssylka" value="<?php echo $temp_link; ?>" placeholder="http://asozd.duma.gov.ru/...">
            <button type="submit" name="submit">Конвертировать</button>
        </form>
        
        <?php if ($error != ''): ?>
            <div class="error">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($result != ''): ?>
            <div class="result">
                <p>Новая ссылка:</p>
                <div class="result-link" id="newLink"><?php echo $result; ?></div>
            </div>
            
        <?php endif; ?>
    </div>
</body>
</html>