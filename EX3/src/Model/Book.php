<?php

namespace App\Model;

class Book
{
    private ?int $id;
    private string $title;
    private string $author;
    private ?string $coverPath;
    private ?string $bookPath;
    private string $readDate;
    private bool $allowDownload;

    public function __construct(?int $id, string $title, string $author, ?string $coverPath, ?string $bookPath, string $readDate, bool $allowDownload)
    {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->coverPath = $coverPath;
        $this->bookPath = $bookPath;
        $this->readDate = $readDate;
        $this->allowDownload = $allowDownload;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getTitle(): string
    {
        return $this->title;
    }
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
    public function getAuthor(): string
    {
        return $this->author;
    }
    public function setAuthor(string $author): void
    {
        $this->author = $author;
    }
    public function getCoverPath(): ?string
    {
        return $this->coverPath;
    }
    public function setCoverPath(?string $path): void
    {
        $this->coverPath = $path;
    }
    public function getBookPath(): ?string
    {
        return $this->bookPath;
    }
    public function setBookPath(?string $path): void
    {
        $this->bookPath = $path;
    }
    public function getReadDate(): string
    {
        return $this->readDate;
    }
    public function setReadDate(string $date): void
    {
        $this->readDate = $date;
    }
    public function isAllowDownload(): bool
    {
        return $this->allowDownload;
    }
    public function setAllowDownload(bool $val): void
    {
        $this->allowDownload = $val;
    }
}