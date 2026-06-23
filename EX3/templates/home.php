<?php
?>
<div class="book-list">
    <?php if (empty($books)) : ?>
        <p>Книг пока нет.</p>
    <?php else : ?>
        <?php foreach ($books as $book) : ?>
            <div class="book-card">
                <?php if ($book->getCoverPath()) : ?>
                    <img src="/uploads/covers/<?= htmlspecialchars($book->getCoverPath()) ?>" alt="Обложка" class="book-cover">
                <?php else : ?>
                    <div class="no-cover">Нет обложки</div>
                <?php endif; ?>
                <div class="book-info">
                    <h3><?= htmlspecialchars($book->getTitle()) ?></h3>
                    <p><strong>Автор:</strong> <?= htmlspecialchars($book->getAuthor()) ?></p>
                    <p><strong>Дата прочтения:</strong> <?= htmlspecialchars($book->getReadDate()) ?></p>
                    <?php if (isset($session) && $session->get('user_id')) : ?>
                        <div class="admin-links">
                            <a href="/book/edit/<?= $book->getId() ?>">Редактировать</a>
                            <a href="/book/delete/<?= $book->getId() ?>" onclick="return confirm('Удалить книгу?')">Удалить</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>