<?php

declare(strict_types=1);

use App\Controller\CruxController;
use App\Controller\DefaultController;
use App\Controller\SecurityController;
use App\Controller\TrailController;
use App\Database;
use App\Repository\CruxRepository;
use App\Repository\TrailRepository;
use App\Repository\UserRepository;
use App\Routing;
use App\Service\MailService;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$isHttps = (
    (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$database = (new Database())->connect();
$trailRepository = new TrailRepository($database);
$cruxRepository = new CruxRepository($database);
$userRepository = new UserRepository($database);
$mailService = new MailService();

$defaultController = new DefaultController();
$trailController = new TrailController($trailRepository, $cruxRepository);
$cruxController = new CruxController($cruxRepository);
$securityController = new SecurityController($userRepository, $mailService);

$routing = new Routing();

$routing->get('/', $defaultController, 'index');
$routing->get('/login', $securityController, 'login');
$routing->post('/login', $securityController, 'login');
$routing->get('/register', $securityController, 'register');
$routing->post('/register', $securityController, 'register');
$routing->post('/logout', $securityController, 'logout');
$routing->get('/trails', $trailController, 'index');
$routing->get('/trails/new', $trailController, 'create');
$routing->get('/trails/{id}/cruxes/{cruxId}', $cruxController, 'showCrux');
$routing->get('/trails/{id}', $trailController, 'show');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    http_response_code(404);
    $defaultController->notFound();
}
