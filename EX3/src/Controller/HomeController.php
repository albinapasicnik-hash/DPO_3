<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Repository\BookRepository;

class HomeController
{
    private BookRepository $bookRepo;

    public function __construct()
    {
        $this->bookRepo = new BookRepository();
    }

    public function index(Request $request, Session $session): void
    {
        $books = $this->bookRepo->orderByDate();

        $content = function () use ($books, $session) {
            require __DIR__ . '/../../templates/home.php';
        };

        require __DIR__ . '/../../templates/layout.php';
    }
}