<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Repository\BookRepository;
use App\Model\Book;
use App\Service\FileUploader;

class BookController
{
    private BookRepository $bookRepo;
    private FileUploader $coverUploader;
    private FileUploader $bookUploader;

    public function __construct()
    {
        $this->bookRepo = new BookRepository();
        $this->coverUploader = new FileUploader(__DIR__ . '/../../public/uploads/covers');
        $this->bookUploader = new FileUploader(__DIR__ . '/../../public/uploads/books');
    }

    private function checkAuth(Session $session): void
    {
        if (!$session->get('user_id')) {
            header('Location: /login');
            exit;
        }
    }

    public function add(Request $request, Session $session): void
    {
        $this->checkAuth($session);

        $book = new Book(null, '', '', null, null, date('Y-m-d'), false);
        $error = '';

        if ($request->isMethod('POST')) {
            $book->setTitle($request->request->get('title'));
            $book->setAuthor($request->request->get('author'));
            $book->setReadDate($request->request->get('read_date'));
            $book->setAllowDownload((bool)$request->request->get('allow_download'));

            $coverFile = $request->files->get('cover');
            if ($coverFile && $coverFile->isValid()) {
                $path = $this->coverUploader->upload($coverFile, ['image/jpeg', 'image/png'], 5 * 1024 * 1024);
                if ($path) {
                    $book->setCoverPath($path);
                } else {
                    $error = 'Ошибка загрузки обложки (допустимы JPG/PNG до 5 МБ)';
                }
            }

            $bookFile = $request->files->get('book_file');
            if ($bookFile && $bookFile->isValid()) {
                $path = $this->bookUploader->upload($bookFile, [], 5 * 1024 * 1024);
                if ($path) {
                    $book->setBookPath($path);
                } else {
                    $error = 'Ошибка загрузки файла книги (максимум 5 МБ)';
                }
            }

            if (empty($error) && $this->bookRepo->save($book)) {
                header('Location: /');
                exit;
            }
        }

        $content = function () use ($book, $error, $session) {
            require __DIR__ . '/../../templates/book_form.php';
        };

        require __DIR__ . '/../../templates/layout.php';
    }

    public function edit(Request $request, Session $session, int $id): void
    {
        $this->checkAuth($session);

        $book = $this->bookRepo->findById($id);
        if (!$book) {
            http_response_code(404);
            echo "Книга не найдена";
            exit;
        }

        $error = '';

        if ($request->isMethod('POST')) {
            $book->setTitle($request->request->get('title'));
            $book->setAuthor($request->request->get('author'));
            $book->setReadDate($request->request->get('read_date'));
            $book->setAllowDownload((bool)$request->request->get('allow_download'));

            if ($request->request->get('delete_cover') && $book->getCoverPath()) {
                $this->coverUploader->delete($book->getCoverPath());
                $book->setCoverPath(null);
            }

            if ($request->request->get('delete_book') && $book->getBookPath()) {
                $this->bookUploader->delete($book->getBookPath());
                $book->setBookPath(null);
            }

            $coverFile = $request->files->get('cover');
            if ($coverFile && $coverFile->isValid()) {
                $path = $this->coverUploader->upload($coverFile, ['image/jpeg', 'image/png'], 5 * 1024 * 1024);
                if ($path) {
                    if ($book->getCoverPath()) {
                        $this->coverUploader->delete($book->getCoverPath());
                    }
                    $book->setCoverPath($path);
                } else {
                    $error = 'Ошибка загрузки обложки';
                }
            }

            $bookFile = $request->files->get('book_file');
            if ($bookFile && $bookFile->isValid()) {
                $path = $this->bookUploader->upload($bookFile, [], 5 * 1024 * 1024);
                if ($path) {
                    if ($book->getBookPath()) {
                        $this->bookUploader->delete($book->getBookPath());
                    }
                    $book->setBookPath($path);
                } else {
                    $error = 'Ошибка загрузки файла книги';
                }
            }

            if (empty($error) && $this->bookRepo->save($book)) {
                header('Location: /');
                exit;
            }
        }

        $content = function () use ($book, $error, $session) {
            require __DIR__ . '/../../templates/book_form.php';
        };

        require __DIR__ . '/../../templates/layout.php';
    }

    public function delete(Request $request, Session $session, int $id): void
    {
        $this->checkAuth($session);

        $book = $this->bookRepo->findById($id);
        if ($book) {
            if ($book->getCoverPath()) {
                $this->coverUploader->delete($book->getCoverPath());
            }
            if ($book->getBookPath()) {
                $this->bookUploader->delete($book->getBookPath());
            }
            $this->bookRepo->delete($id);
        }
        header('Location: /');
        exit;
    }
}