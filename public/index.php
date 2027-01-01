<?php

declare(strict_types=1);

use App\Controller\CruxController;
use App\Controller\DefaultController;
use App\Controller\LocaleController;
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
use App\Service\Translator;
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

$locale = (string) ($_SESSION['lang'] ?? Translator::DEFAULT_LOCALE);
if (!in_array($locale, Translator::LOCALES, true)) {
    $locale = Translator::DEFAULT_LOCALE;
}
$_SESSION['lang'] = $locale;
$translator = new Translator($locale);

$database = (new Database())->connect();
$trailRepository = new TrailRepository($database);
$trailWaypointRepository = new TrailWaypointRepository($database);
$cruxRepository = new CruxRepository($database);
$cruxMediaRepository = new CruxMediaRepository($database);
$userRepository = new UserRepository($database);
$mailService = new MailService();
$uploadService = new UploadService($translator);
$youtubeVideo = new YoutubeVideo();
$gpxParser = new GpxParser($translator);
$waypointNamer = new MapaTurystycznaWaypointNamer();

if (!empty($_SESSION['user_id'])) {
    $sessionUser = $userRepository->find((int) $_SESSION['user_id']);

    if ($sessionUser === null) {
        $savedLocale = $_SESSION['lang'] ?? $locale;
        $_SESSION = [];
        $_SESSION['lang'] = $savedLocale;
    } else {
        $_SESSION['user_email'] = $sessionUser->getEmail();
        $_SESSION['user_name'] = $sessionUser->getName();
        $_SESSION['user_role'] = $sessionUser->getRole();
    }
}

$defaultController = new DefaultController($translator, $trailRepository, $cruxRepository);
$trailController = new TrailController(
    $translator,
    $trailRepository,
    $cruxRepository,
    $cruxMediaRepository,
    $uploadService,
    $trailWaypointRepository,
    $gpxParser,
    $waypointNamer,
);
$cruxController = new CruxController(
    $translator,
    $cruxRepository,
    $cruxMediaRepository,
    $trailRepository,
    $uploadService,
    $youtubeVideo,
);
$securityController = new SecurityController($translator, $userRepository, $mailService);
$localeController = new LocaleController($translator);

$routing = new Routing();

$routing->get('/', $defaultController, 'index');
$routing->get('/login', $securityController, 'login');
$routing->post('/login', $securityController, 'login');
$routing->get('/register', $securityController, 'register');
$routing->post('/register', $securityController, 'register');
$routing->post('/logout', $securityController, 'logout');
$routing->get('/lang/pl', $localeController, 'polish');
$routing->get('/lang/en', $localeController, 'english');
$routing->get('/api/trails', $trailController, 'apiIndex');
$routing->post('/api/trails', $trailController, 'apiFilter');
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
