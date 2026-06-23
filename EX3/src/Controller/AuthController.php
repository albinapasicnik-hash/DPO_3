<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Repository\UserRepository;

class AuthController
{
    public function login(Request $request, Session $session): void
    {
        if ($session->get('user_id')) {
            header('Location: /');
            exit;
        }

        $error = '';
        if ($request->isMethod('POST')) {
            $username = $request->request->get('username');
            $password = $request->request->get('password');

            $userRepo = new UserRepository();
            $user = $userRepo->findByUsername($username);
            if ($user && password_verify($password, $user['password'])) {
                $session->set('user_id', $user['id']);
                $session->set('username', $user['username']);
                header('Location: /');
                exit;
            } else {
                $error = 'Неверный логин или пароль';
            }
        }
        $content = function () use ($error) {
            require __DIR__ . '/../../templates/login.php';
        };

        require __DIR__ . '/../../templates/layout.php';
    }

    public function logout(Session $session): void
    {
        $session->invalidate();
        header('Location: /');
        exit;
    }
}