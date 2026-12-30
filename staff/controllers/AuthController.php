<?php
declare(strict_types=1);

final class AuthController
{
    public static function showLogin(): void
    {
        if (Auth::check()) {
            Response::redirect(route_url('dashboard'));
        }
        Blade::render('auth.login', [
            'pageTitle' => 'Sign In — ' . APP_NAME,
            'flash'     => Response::consumeFlash(),
        ]);
    }

    public static function login(): void
    {
        Csrf::verifyOrAbort();
        $email = Validator::cleanEmail($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        if (!$email || $password === '') {
            Response::flash('error', 'Please enter a valid email and password.');
            Response::redirect(route_url('login'));
        }

        $status = Auth::attemptStatus($email, $password);
        if ($status === 'ok') {
            Response::flash('success', 'Welcome back to ' . APP_NAME . '!');
            Response::redirect(route_url('dashboard'));
        }
        if ($status === 'throttled') {
            Response::flash('error', 'Too many failed login attempts. Please wait 15 minutes before trying again.');
            Response::redirect(route_url('login'));
        }

        Response::flash('error', 'Invalid credentials or inactive account.');
        Response::redirect(route_url('login'));
    }

    public static function logout(): void
    {
        Auth::logout();
        Response::flash('success', 'You have been signed out safely.');
        Response::redirect(route_url('login'));
    }
}
