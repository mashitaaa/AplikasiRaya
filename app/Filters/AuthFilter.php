<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter autentikasi + otorisasi berbasis peran.
 * Pemakaian di route: ['filter' => 'auth:admin,organizer']
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session('user');
        if (! $user) {
            // Kembali ke halaman asal setelah login (untuk POST, ke halaman sebelumnya).
            session()->set('redirect_after_login', strtolower($request->getMethod()) === 'get' ? current_url() : previous_url());

            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }
        if ($arguments && ! in_array($user['role'], $arguments, true)) {
            return redirect()->to(self::home($user['role']))->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    public static function home(string $role): string
    {
        return match ($role) {
            'admin', 'organizer' => '/panel',
            'officer'            => '/scan',
            default              => '/',
        };
    }
}
