<?php

declare(strict_types=1);

namespace App\Core;

use Nette;
use Nette\Application\Routers\RouteList;

final class RouterFactory
{
	use Nette\StaticClass;

	public static function createRouter(): RouteList
	{
		$router = new RouteList;

		// 1. Admin modul (všetko pod /admin)
		$router->withModule('Admin')
			->addRoute('admin/<presenter=Homepage>/<action=default>[/<id>]');

		// 2. Front modul (verejná časť webu)
		$frontRouter = $router->withModule('Front');
		$frontRouter->addRoute('index.php', 'Homepage:default', $frontRouter::ONE_WAY);
		$frontRouter->addRoute('<presenter=Homepage>/<action=default>[/<id>]');

		return $router;
	}
}
