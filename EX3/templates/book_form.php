<?php

?>
<div class="form-container">
    <h2><?= $book->getId() ? 'Редактировать книгу' : 'Добавить книгу' ?></h2>
    <?php if ($error) : ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Название *</label>
            <input type="text" name="title" value="<?= htmlspecialchars($book->getTitle()) ?>" required>
        </div>
        <div class="form-group">
            <label>Автор *</label>
            <input type="text" name="author" value="<?= htmlspecialchars($book->getAuthor()) ?>" required>
        </div>
        <div class="form-group">
            <label>Дата прочтения *</label>
            <input type="date" name="read_date" value="<?= htmlspecialchars($book->getReadDate()) ?>" required>
        </div>
        <div class="form-group">
            <label>Обложка (PNG/JPG, до 5 МБ)</label>
            <?php if ($book->getCoverPath()) : ?>
                <div class="current-file">
                    <img src="/uploads/covers/<?= htmlspecialchars($book->getCoverPath()) ?>" style="max-width:100px">
                    <label><input type="checkbox" name="delete_cover"> Удалить текущую обложку</label>
                </div>
            <?php endif; ?>
            <input type="file" name="cover" accept="image/png,image/jpeg">
        </div>
        <div class="form-group">
            <label>Файл книги (до 5 МБ)</label>
            <?php if ($book->getBookPath()) : ?>
                <div class="current-file">
                    <a href="/uploads/books/<?= htmlspecialchars($book->getBookPath()) ?>" target="_blank">Текущий файл</a>
                    <label><input type="checkbox" name="delete_book"> Удалить текущий файл</label>
                </div>
            <?php endif; ?>
            <input type="file" name="book_file">
        </div>
        <div class="form-group">
        </div>
        <button type="submit">Сохранить</button>
        <a href="/" class="cancel">Отмена</a>
    </form>
</div>