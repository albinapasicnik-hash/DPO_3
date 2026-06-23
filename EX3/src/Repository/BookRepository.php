<?php

namespace App\Repository;

use App\Config\Database;
use App\Model\Book;
use PDO;

class BookRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function orderByDate(): array
    {
        $stmt = $this->db->query("SELECT * FROM books ORDER BY read_date DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, 'hydrate'], $rows);
    }

    public function findById(int $id): ?Book
    {
        $stmt = $this->db->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->hydrate($row) : null;
    }

    public function save(Book $book): bool
    {
        if ($book->getId()) {
            $sql = "UPDATE books SET title=?, author=?, cover_path=?, book_path=?, read_date=?, allow_download=? WHERE id=?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $book->getTitle(),
                $book->getAuthor(),
                $book->getCoverPath(),
                $book->getBookPath(),
                $book->getReadDate(),
                (int)$book->isAllowDownload(),
                $book->getId()
            ]);
        } else {
            $sql = "INSERT INTO books (title, author, cover_path, book_path, read_date, allow_download) VALUES (?,?,?,?,?,?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                $book->getTitle(),
                $book->getAuthor(),
                $book->getCoverPath(),
                $book->getBookPath(),
                $book->getReadDate(),
                (int)$book->isAllowDownload()
            ]);
        }
    }

    // Удаляет книгу из базы данных
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM books WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Преобразует строку базы данных в объект Book
    private function hydrate(array $row): Book
    {
        return new Book(
            (int)$row['id'],
            $row['title'],
            $row['author'],
            $row['cover_path'],
            $row['book_path'],
            $row['read_date'],
            (bool)$row['allow_download']
        );
    }
}