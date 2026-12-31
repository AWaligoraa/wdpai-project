<?php

declare(strict_types=1);

use App\Controller\CruxController;
use App\Controller\DefaultController;
use App\Controller\SecurityController;
use App\Controller\TrailController;
use App\Database;
use App\Repository\CruxMediaRepository;
use App\Repository\CruxRepository;
use App\Repository\TrailRepository;
use App\Repository\TrailWaypointRepository;
use App\Repository\UserRepository;
use App\Routing;
use App\Service\GpxParser;
use App\Service\MailService;
use App\Service\MapaTurystycznaWaypointNamer;
use App\Service\UploadService;
use App\Service\YoutubeVideo;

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
$trailWaypointRepository = new TrailWaypointRepository($database);
$cruxRepository = new CruxRepository($database);
$cruxMediaRepository = new CruxMediaRepository($database);
$userRepository = new UserRepository($database);
$mailService = new MailService();
$uploadService = new UploadService();
$youtubeVideo = new YoutubeVideo();
$gpxParser = new GpxParser();
$waypointNamer = new MapaTurystycznaWaypointNamer();

if (!empty($_SESSION['user_id'])) {
    $sessionUser = $userRepository->find((int) $_SESSION['user_id']);

    if ($sessionUser === null) {
        $_SESSION = [];
    } else {
        $_SESSION['user_email'] = $sessionUser->getEmail();
        $_SESSION['user_name'] = $sessionUser->getName();
        $_SESSION['user_role'] = $sessionUser->getRole();
    }
}

$defaultController = new DefaultController($trailRepository, $cruxRepository);
$trailController = new TrailController(
    $trailRepository,
    $cruxRepository,
    $cruxMediaRepository,
    $uploadService,
    $trailWaypointRepository,
    $gpxParser,
    $waypointNamer,
);
$cruxController = new CruxController(
    $cruxRepository,
    $cruxMediaRepository,
    $trailRepository,
    $uploadService,
    $youtubeVideo,
);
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
$routing->post('/trails/new', $trailController, 'create');
$routing->get('/trails/{id}/edit', $trailController, 'edit');
$routing->post('/trails/{id}/edit', $trailController, 'edit');
$routing->get('/trails/{id}/cruxes/new', $cruxController, 'create');
$routing->post('/trails/{id}/cruxes/new', $cruxController, 'create');
$routing->get('/trails/{id}/cruxes/{cruxId}/edit', $cruxController, 'edit');
$routing->post('/trails/{id}/cruxes/{cruxId}/edit', $cruxController, 'edit');
$routing->post('/trails/{id}/cruxes/{cruxId}/delete', $cruxController, 'delete');
$routing->get('/trails/{id}/cruxes/{cruxId}', $cruxController, 'showCrux');
$routing->post('/trails/{id}/delete', $trailController, 'delete');
$routing->get('/trails/{id}', $trailController, 'show');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    http_response_code(404);
    $defaultController->notFound();
}
