<?php
declare(strict_types=1);
use App\Controller\HomeController;
use GalacticShrine\Ender\DependencyInjection\Container;
use GalacticShrine\Ender\TextManager\TextManager;
use GalacticShrine\Ender\WebAppBundle\WebApplication;
return static function (Container $Services): void {
    $Services->Factory(HomeController::class, static fn (Container $C) =>
        new HomeController($C->Get(WebApplication::class), $C->Get(TextManager::class)));
};
