<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Response;
use App\Middleware\AuthMiddleware;
use App\Middleware\AdminMiddleware;

class PageController
{
    public function landing(array $p): void
    {
        if (Auth::check()) Response::redirect('/kesfet');
        Response::view('pages/landing');
    }
    public function login(array $p): void
    {
        if (Auth::check()) Response::redirect('/kesfet');
        Response::view('pages/login');
    }
    public function register(array $p): void
    {
        if (Auth::check()) Response::redirect('/kesfet');
        Response::view('pages/register');
    }
    public function explore(array $p): void
    {
        AuthMiddleware::handle();
        Response::view('pages/explore');
    }
    public function createListing(array $p): void
    {
        AuthMiddleware::handle();
        Response::view('pages/listing-create');
    }
    public function listingDetail(array $p): void
    {
        AuthMiddleware::handle();
        Response::view('pages/listing-detail', ['listingId' => (int)($p['id'] ?? 0)]);
    }
    public function messages(array $p): void
    {
        AuthMiddleware::handle();
        Response::view('pages/messages');
    }
    public function conversation(array $p): void
    {
        AuthMiddleware::handle();
        Response::view('pages/conversation', ['convId' => (int)($p['id'] ?? 0)]);
    }
    public function myProfile(array $p): void
    {
        AuthMiddleware::handle();
        Response::view('pages/profile-me');
    }
    public function userProfile(array $p): void
    {
        AuthMiddleware::handle();
        Response::view('pages/profile', ['username' => $p['username'] ?? '']);
    }
    public function admin(array $p): void
    {
        AdminMiddleware::handle();
        Response::view('pages/admin/dashboard');
    }
    public function adminUsers(array $p): void
    {
        AdminMiddleware::handle();
        Response::view('pages/admin/users');
    }
    public function adminListings(array $p): void
    {
        AdminMiddleware::handle();
        Response::view('pages/admin/listings');
    }
    public function adminReports(array $p): void
    {
        AdminMiddleware::handle();
        Response::view('pages/admin/reports');
    }
}
