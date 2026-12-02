<?php

namespace App\Controllers;

use App\Libraries\OrderService;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /** @var CLIRequest|IncomingRequest */
    protected $request;

    protected $helpers = ['url', 'form', 'raya'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Lepas otomatis kuota dari pesanan yang melewati batas waktu bayar.
        if (! is_cli()) {
            (new OrderService())->expireOverdue();
        }
    }

    protected function user(): ?array
    {
        return session('user');
    }

    protected function isAdmin(): bool
    {
        return ($this->user()['role'] ?? null) === 'admin';
    }

    /** Organizer hanya boleh mengakses event miliknya sendiri. */
    protected function canManageEvent(?array $event): bool
    {
        return $event && ($this->isAdmin() || (int) $event['organizer_id'] === (int) $this->user()['id']);
    }
}
