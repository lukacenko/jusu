<?php
// source: array
// source: C:\xampp\htdocs\web-project\jusu/config/common.neon
// source: C:\xampp\htdocs\web-project\jusu/config/services.neon
// source: array

/** @noinspection PhpParamsInspection,PhpMethodMayBeStaticInspection */

declare(strict_types=1);

class Container_ae329c4532_c59dacee extends Nette\DI\Container
{
	protected array $tags = [
		'nette.inject' => [
			'application.1' => true,
			'application.10' => true,
			'application.11' => true,
			'application.12' => true,
			'application.13' => true,
			'application.14' => true,
			'application.15' => true,
			'application.16' => true,
			'application.17' => true,
			'application.18' => true,
			'application.2' => true,
			'application.3' => true,
			'application.4' => true,
			'application.5' => true,
			'application.6' => true,
			'application.7' => true,
			'application.8' => true,
			'application.9' => true,
		],
	];

	protected array $aliases = [
		'application' => 'application.application',
		'cacheStorage' => 'cache.storage',
		'httpRequest' => 'http.request',
		'httpResponse' => 'http.response',
		'nette.cacheJournal' => 'cache.journal',
		'nette.httpRequestFactory' => 'http.requestFactory',
		'nette.latteFactory' => 'latte.latteFactory',
		'nette.mailer' => 'mail.mailer',
		'nette.presenterFactory' => 'application.presenterFactory',
		'nette.templateFactory' => 'latte.templateFactory',
		'nette.userStorage' => 'security.userStorage',
		'session' => 'session.session',
		'user' => 'security.user',
	];

	protected array $wiring = [
		'Nette\DI\Container' => [['container']],
		'Nette\Application\Application' => [['application.application']],
		'Nette\Application\IPresenterFactory' => [['application.presenterFactory']],
		'Nette\Application\LinkGenerator' => [['application.linkGenerator']],
		'Nette\Assets\Registry' => [['assets.registry']],
		'Nette\Caching\Storages\Journal' => [['cache.journal']],
		'Nette\Caching\Storage' => [['cache.storage']],
		'Nette\Http\RequestFactory' => [['http.requestFactory']],
		'Nette\Http\IRequest' => [['http.request']],
		'Nette\Http\Request' => [['http.request']],
		'Nette\Http\IResponse' => [['http.response']],
		'Nette\Http\Response' => [['http.response']],
		'Nette\Bridges\ApplicationLatte\LatteFactory' => [['latte.latteFactory']],
		'Nette\Application\UI\TemplateFactory' => [['latte.templateFactory']],
		'Nette\Bridges\ApplicationLatte\TemplateFactory' => [['latte.templateFactory']],
		'Nette\Mail\Mailer' => [['mail.mailer']],
		'Nette\Security\Passwords' => [['security.passwords']],
		'Nette\Security\UserStorage' => [['security.userStorage']],
		'Nette\Security\User' => [['security.user']],
		'Nette\Http\Session' => [['session.session']],
		'Tracy\ILogger' => [['tracy.logger']],
		'Tracy\BlueScreen' => [['tracy.blueScreen']],
		'Tracy\Bar' => [['tracy.bar']],
		'Dibi\IConnection' => [['dibi.connection']],
		'Dibi\Connection' => [['dibi.connection']],
		'Tracy\IBarPanel' => [['dibi.panel', 'translation.tracyPanel']],
		'Dibi\Bridges\Tracy\Panel' => [['dibi.panel']],
		'Contributte\Translation\LocaleResolver' => [['translation.localeResolver']],
		'Contributte\Translation\LocalesResolvers\ResolverInterface' => [
			[
				'translation.localeResolverSession',
				'translation.localeResolverRouter',
				'translation.localeResolverParameter',
				'translation.localeResolverHeader',
			],
		],
		'Contributte\Translation\LocalesResolvers\Session' => [['translation.localeResolverSession']],
		'Contributte\Translation\LocalesResolvers\Router' => [['translation.localeResolverRouter']],
		'Contributte\Translation\LocalesResolvers\Parameter' => [['translation.localeResolverParameter']],
		'Contributte\Translation\LocalesResolvers\Header' => [['translation.localeResolverHeader']],
		'Contributte\Translation\FallbackResolver' => [['translation.fallbackResolver']],
		'Symfony\Component\Config\ConfigCacheFactoryInterface' => [['translation.configCacheFactory']],
		'Symfony\Component\Config\ConfigCacheFactory' => [['translation.configCacheFactory']],
		'Symfony\Component\Translation\Translator' => [['translation.translator']],
		'Symfony\Contracts\Translation\TranslatorInterface' => [['translation.translator']],
		'Symfony\Component\Translation\TranslatorBagInterface' => [1 => ['translation.translator']],
		'Symfony\Contracts\Translation\LocaleAwareInterface' => [1 => ['translation.translator']],
		'Nette\Localization\Translator' => [['translation.translator']],
		'Contributte\Translation\Translator' => [['translation.translator']],
		'Symfony\Component\Translation\Loader\ArrayLoader' => [['translation.loaderNeon']],
		'Symfony\Component\Translation\Loader\LoaderInterface' => [['translation.loaderNeon']],
		'Contributte\Translation\Loaders\Neon' => [['translation.loaderNeon']],
		'Contributte\Translation\Tracy\Panel' => [['translation.tracyPanel']],
		'Nette\Routing\RouteList' => [['01']],
		'Nette\Routing\Router' => [['01']],
		'ArrayAccess' => [
			2 => [
				'01',
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\Application\Routers\RouteList' => [['01']],
		'App\Model\Repository' => [['02', '03', '04']],
		'App\Model\HomepageRepository' => [['02']],
		'App\Model\ClankyRepository' => [['03']],
		'App\Model\GaleriaRepository' => [['04']],
		'Nette\Security\Authenticator' => [['05']],
		'Nette\Security\IAuthenticator' => [['05']],
		'AdminModule\Todo\Authenticator' => [['05']],
		'AdminModule\Todo\Repository' => [['06', '07', '08', '09', '010', '011', '012', '013', '014', '015']],
		'AdminModule\Todo\UserRepository' => [['06']],
		'AdminModule\Todo\ClankyRepository' => [['07']],
		'AdminModule\Todo\SpravaRepository' => [['08']],
		'AdminModule\Todo\StrankaRepository' => [['09']],
		'AdminModule\Todo\HomepageRepository' => [['010']],
		'AdminModule\Todo\NastaveniaRepository' => [['011']],
		'AdminModule\Todo\UploadRepository' => [['012']],
		'AdminModule\Todo\MultimediaRepository' => [['013']],
		'AdminModule\Todo\GaleriaclankyRepository' => [['014']],
		'AdminModule\Todo\KategorieRepository' => [['015']],
		'AdminModule\BasePresenter' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
			],
		],
		'Nette\Application\UI\Presenter' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\Application\UI\Control' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\Application\UI\Component' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\ComponentModel\Container' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\ComponentModel\Component' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\ComponentModel\IComponent' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\ComponentModel\IContainer' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\Application\UI\SignalReceiver' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\Application\UI\StatePersistent' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\Application\UI\Renderable' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.16',
			],
		],
		'Nette\Application\IPresenter' => [
			2 => [
				'application.1',
				'application.2',
				'application.3',
				'application.4',
				'application.5',
				'application.6',
				'application.7',
				'application.8',
				'application.9',
				'application.10',
				'application.11',
				'application.12',
				'application.13',
				'application.14',
				'application.15',
				'application.16',
				'application.17',
				'application.18',
			],
		],
		'AdminModule\ClankyPresenter' => [2 => ['application.1']],
		'AdminModule\GaleriaclankyPresenter' => [2 => ['application.2']],
		'AdminModule\HomepagePresenter' => [2 => ['application.3']],
		'AdminModule\KategoriaPresenter' => [2 => ['application.4']],
		'AdminModule\MultimediaPresenter' => [2 => ['application.5']],
		'AdminModule\NastaveniaPresenter' => [2 => ['application.6']],
		'AdminModule\SignPresenter' => [2 => ['application.7']],
		'AdminModule\SpravaPresenter' => [2 => ['application.8']],
		'AdminModule\StrankaPresenter' => [2 => ['application.9']],
		'AdminModule\UploadPresenter' => [2 => ['application.10']],
		'App\Presentation\Front\BasePresenter' => [2 => ['application.11', 'application.12', 'application.13']],
		'App\Presentation\Front\ClankyPresenter' => [2 => ['application.11']],
		'App\Presentation\Front\Galeria\GaleriaPresenter' => [2 => ['application.12']],
		'App\Presentation\Front\HomepagePresenter' => [2 => ['application.13']],
		'App\Presentation\Error\Error4xx\Error4xxPresenter' => [2 => ['application.14']],
		'App\Presentation\Error\Error5xx\Error5xxPresenter' => [2 => ['application.15']],
		'App\Presentation\Home\HomePresenter' => [2 => ['application.16']],
		'NetteModule\ErrorPresenter' => [2 => ['application.17']],
		'NetteModule\MicroPresenter' => [2 => ['application.18']],
		'Contributte\Translation\Latte\Filters' => [['translation.latte.filters']],
		'Latte\Extension' => [['translation.latte.extension']],
		'Contributte\Translation\Latte\TranslatorExtension' => [['translation.latte.extension']],
	];


	/**
	 * @param  mixed[]  $params
	 */
	public function __construct(array $params = [])
	{
		parent::__construct($params);
	}


	public function createService01(): Nette\Application\Routers\RouteList
	{
		return App\Core\RouterFactory::createRouter();
	}


	public function createService02(): App\Model\HomepageRepository
	{
		return new App\Model\HomepageRepository($this->getService('dibi.connection'));
	}


	public function createService03(): App\Model\ClankyRepository
	{
		return new App\Model\ClankyRepository($this->getService('dibi.connection'));
	}


	public function createService04(): App\Model\GaleriaRepository
	{
		return new App\Model\GaleriaRepository($this->getService('dibi.connection'));
	}


	public function createService05(): AdminModule\Todo\Authenticator
	{
		return new AdminModule\Todo\Authenticator($this->getService('06'));
	}


	public function createService06(): AdminModule\Todo\UserRepository
	{
		return new AdminModule\Todo\UserRepository($this->getService('dibi.connection'));
	}


	public function createService07(): AdminModule\Todo\ClankyRepository
	{
		return new AdminModule\Todo\ClankyRepository($this->getService('dibi.connection'));
	}


	public function createService08(): AdminModule\Todo\SpravaRepository
	{
		return new AdminModule\Todo\SpravaRepository($this->getService('dibi.connection'));
	}


	public function createService09(): AdminModule\Todo\StrankaRepository
	{
		return new AdminModule\Todo\StrankaRepository($this->getService('dibi.connection'));
	}


	public function createService010(): AdminModule\Todo\HomepageRepository
	{
		return new AdminModule\Todo\HomepageRepository($this->getService('dibi.connection'));
	}


	public function createService011(): AdminModule\Todo\NastaveniaRepository
	{
		return new AdminModule\Todo\NastaveniaRepository($this->getService('dibi.connection'));
	}


	public function createService012(): AdminModule\Todo\UploadRepository
	{
		return new AdminModule\Todo\UploadRepository($this->getService('dibi.connection'));
	}


	public function createService013(): AdminModule\Todo\MultimediaRepository
	{
		return new AdminModule\Todo\MultimediaRepository($this->getService('dibi.connection'));
	}


	public function createService014(): AdminModule\Todo\GaleriaclankyRepository
	{
		return new AdminModule\Todo\GaleriaclankyRepository($this->getService('dibi.connection'));
	}


	public function createService015(): AdminModule\Todo\KategorieRepository
	{
		return new AdminModule\Todo\KategorieRepository($this->getService('dibi.connection'));
	}


	public function createServiceApplication__1(): AdminModule\ClankyPresenter
	{
		$service = new AdminModule\ClankyPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->inject($this->getService('07'), $this->getService('05'));
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__10(): AdminModule\UploadPresenter
	{
		$service = new AdminModule\UploadPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->inject($this->getService('012'), $this->getService('05'), $this->getService('05'));
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__11(): App\Presentation\Front\ClankyPresenter
	{
		$service = new App\Presentation\Front\ClankyPresenter($this->getService('dibi.connection'));
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->injectClankyRepository($this->getService('03'));
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__12(): App\Presentation\Front\Galeria\GaleriaPresenter
	{
		$service = new App\Presentation\Front\Galeria\GaleriaPresenter($this->getService('dibi.connection'));
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->injectGaleriaRepository($this->getService('04'));
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__13(): App\Presentation\Front\HomepagePresenter
	{
		$service = new App\Presentation\Front\HomepagePresenter($this->getService('dibi.connection'));
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->injectHomepageRepository($this->getService('02'));
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__14(): App\Presentation\Error\Error4xx\Error4xxPresenter
	{
		$service = new App\Presentation\Error\Error4xx\Error4xxPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__15(): App\Presentation\Error\Error5xx\Error5xxPresenter
	{
		return new App\Presentation\Error\Error5xx\Error5xxPresenter($this->getService('tracy.logger'));
	}


	public function createServiceApplication__16(): App\Presentation\Home\HomePresenter
	{
		$service = new App\Presentation\Home\HomePresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__17(): NetteModule\ErrorPresenter
	{
		return new NetteModule\ErrorPresenter($this->getService('tracy.logger'));
	}


	public function createServiceApplication__18(): NetteModule\MicroPresenter
	{
		return new NetteModule\MicroPresenter($this, $this->getService('http.request'), $this->getService('01'));
	}


	public function createServiceApplication__2(): AdminModule\GaleriaclankyPresenter
	{
		$service = new AdminModule\GaleriaclankyPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->inject($this->getService('014'), $this->getService('05'), $this->getService('05'));
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__3(): AdminModule\HomepagePresenter
	{
		$service = new AdminModule\HomepagePresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->inject($this->getService('010'), $this->getService('05'), $this->getService('05'));
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__4(): AdminModule\KategoriaPresenter
	{
		$service = new AdminModule\KategoriaPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->inject($this->getService('015'), $this->getService('05'));
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__5(): AdminModule\MultimediaPresenter
	{
		$service = new AdminModule\MultimediaPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->model = $this->getService('013');
		$service->authenticator = $this->getService('05');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__6(): AdminModule\NastaveniaPresenter
	{
		$service = new AdminModule\NastaveniaPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->inject($this->getService('011'), $this->getService('05'), $this->getService('05'));
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__7(): AdminModule\SignPresenter
	{
		$service = new AdminModule\SignPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__8(): AdminModule\SpravaPresenter
	{
		$service = new AdminModule\SpravaPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->inject($this->getService('08'), $this->getService('05'));
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__9(): AdminModule\StrankaPresenter
	{
		$service = new AdminModule\StrankaPresenter;
		$service->injectPrimary(
			$this->getService('http.request'),
			$this->getService('http.response'),
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('session.session'),
			$this->getService('security.user'),
			$this->getService('latte.templateFactory'),
		);
		$service->injectDependencies($this->getService('09'), $this->getService('05'));
		$service->translatorSessionResolver = $this->getService('translation.localeResolverSession');
		$service->translator = $this->getService('translation.translator');
		$service->invalidLinkMode = 5;
		return $service;
	}


	public function createServiceApplication__application(): Nette\Application\Application
	{
		$service = new Nette\Application\Application(
			$this->getService('application.presenterFactory'),
			$this->getService('01'),
			$this->getService('http.request'),
			$this->getService('http.response'),
		);
		Nette\Bridges\ApplicationDI\ApplicationExtension::initializeBlueScreenPanel(
			$this->getService('tracy.blueScreen'),
			$service,
		);
		$this->getService('tracy.bar')->addPanel(new Nette\Bridges\ApplicationTracy\RoutingPanel(
			$this->getService('01'),
			$this->getService('http.request'),
			$this->getService('application.presenterFactory'),
		));
		return $service;
	}


	public function createServiceApplication__linkGenerator(): Nette\Application\LinkGenerator
	{
		return new Nette\Application\LinkGenerator(
			$this->getService('01'),
			$this->getService('http.request')->getUrl(),
			$this->getService('application.presenterFactory'),
		);
	}


	public function createServiceApplication__presenterFactory(): Nette\Application\IPresenterFactory
	{
		$service = new Nette\Application\PresenterFactory(new Nette\Bridges\ApplicationDI\PresenterFactoryCallback(
			$this,
			'C:\xampp\htdocs\web-project\jusu/temp/cache/nette.application/touch',
		));
		$service->setMapping([
			'Admin' => 'AdminModule\*Presenter',
			'Front' => 'App\Presentation\Front\*\*Presenter',
			'*' => 'App\Presentation\*\*Presenter',
		]);
		return $service;
	}


	public function createServiceAssets__registry(): Nette\Assets\Registry
	{
		$service = new Nette\Assets\Registry;
		$baseUrl = new Nette\Http\UrlImmutable(rtrim(trim($this->getByType('Nette\Http\IRequest')->getUrl()->getBaseUrl(), "/"), '/') . '/');
		$service->addMapper(
			'default',
			new Nette\Assets\FilesystemMapper(
			rtrim($baseUrl->resolve('assets')->getAbsoluteUrl(), '/'),
			rtrim(Nette\Utils\FileSystem::resolvePath('C:\xampp\htdocs\web-project\jusu\www', 'assets'), '\/'),
			[],
			true,
		),
		);
		return $service;
	}


	public function createServiceCache__journal(): Nette\Caching\Storages\Journal
	{
		return new Nette\Caching\Storages\SQLiteJournal('C:\xampp\htdocs\web-project\jusu/temp/cache/journal.s3db');
	}


	public function createServiceCache__storage(): Nette\Caching\Storage
	{
		return new Nette\Caching\Storages\FileStorage('C:\xampp\htdocs\web-project\jusu/temp/cache', $this->getService('cache.journal'));
	}


	public function createServiceContainer(): Nette\DI\Container
	{
		return $this;
	}


	public function createServiceDibi__connection(): Dibi\Connection
	{
		$service = new Dibi\Connection([
			'driver' => 'mysqli',
			'host' => '127.0.0.1',
			'username' => 'root',
			'password' => '',
			'database' => 'phpmyadmin',
			'lazy' => true,
			'result' => [
				'formatDateTime' => 'H:i d.m.Y',
				'normalize' => true,
				'formatTimeInterval' => null,
				'formatJson' => null,
			],
			'autowired' => true,
			'flags' => null,
			'explain' => true,
			'filter' => true,
			'name' => null,
			'onConnect' => [],
			'substitutes' => [],
		]);
		Tracy\Debugger::getBlueScreen()->addPanel(['Dibi\Bridges\Tracy\Panel', 'renderException']);
		$this->getService('dibi.panel')->register($service);
		return $service;
	}


	public function createServiceDibi__panel(): Dibi\Bridges\Tracy\Panel
	{
		return new Dibi\Bridges\Tracy\Panel(true, 60);
	}


	public function createServiceHttp__request(): Nette\Http\Request
	{
		return $this->getService('http.requestFactory')->fromGlobals();
	}


	public function createServiceHttp__requestFactory(): Nette\Http\RequestFactory
	{
		$service = new Nette\Http\RequestFactory;
		$service->setProxy([], false, true);
		return $service;
	}


	public function createServiceHttp__response(): Nette\Http\Response
	{
		$service = new Nette\Http\Response;
		$service->cookieSecure = $this->getService('http.request')->isSecured();
		return $service;
	}


	public function createServiceLatte__latteFactory(): Nette\Bridges\ApplicationLatte\LatteFactory
	{
		return new class ($this) implements Nette\Bridges\ApplicationLatte\LatteFactory {
			public function __construct(
				private Container_ae329c4532_c59dacee $container,
			) {
			}


			public function create(?Nette\Application\UI\Control $control = null): Latte\Engine
			{
				$service = new Latte\Engine;
				$service->setCacheDirectory('C:\xampp\htdocs\web-project\jusu/temp/cache/latte');
				$service->setAutoRefresh(true);
				$service->setFeature(\Latte\Feature::StrictTypes, false);
				$service->setFeature(\Latte\Feature::StrictParsing, false);
				$service->setFeature(\Latte\Feature::ScopedLoopVariables, false);
				$service->setFeature(\Latte\Feature::Dedent, false);
				$service->enablePhpLinter(null);
				$service->setLocale(null);
				$service->addExtension(new Nette\Bridges\ApplicationLatte\UIExtension($control));
				$service->addExtension(new Nette\Bridges\CacheLatte\CacheExtension($this->container->getService('cache.storage')));
				$service->addExtension(new Nette\Bridges\FormsLatte\FormsExtension);
				$service->addExtension(new Nette\Bridges\AssetsLatte\LatteExtension($this->container->getService('assets.registry')));
				$service->addExtension($this->container->getService('translation.latte.extension'));
				return $service;
			}
		};
	}


	public function createServiceLatte__templateFactory(): Nette\Bridges\ApplicationLatte\TemplateFactory
	{
		$service = new Nette\Bridges\ApplicationLatte\TemplateFactory(
			$this->getService('latte.latteFactory'),
			$this->getService('http.request'),
			$this->getService('security.user'),
			null,
		);
		Nette\Bridges\ApplicationDI\LatteExtension::initLattePanel($service, $this->getService('tracy.bar'), false);
		return $service;
	}


	public function createServiceMail__mailer(): Nette\Mail\Mailer
	{
		return new Nette\Mail\SendmailMailer;
	}


	public function createServiceSecurity__passwords(): Nette\Security\Passwords
	{
		return new Nette\Security\Passwords;
	}


	public function createServiceSecurity__user(): Nette\Security\User
	{
		$service = new Nette\Security\User($this->getService('security.userStorage'), $this->getService('05'));
		$this->getService('tracy.bar')->addPanel(new Nette\Bridges\SecurityTracy\UserPanel($service));
		return $service;
	}


	public function createServiceSecurity__userStorage(): Nette\Security\UserStorage
	{
		return new Nette\Bridges\SecurityHttp\SessionStorage($this->getService('session.session'));
	}


	public function createServiceSession__session(): Nette\Http\Session
	{
		$service = new Nette\Http\Session($this->getService('http.request'), $this->getService('http.response'));
		$service->setExpiration('30 days');
		$service->setOptions(['cookieSamesite' => 'Lax']);
		return $service;
	}


	public function createServiceTracy__bar(): Tracy\Bar
	{
		return Tracy\Debugger::getBar();
	}


	public function createServiceTracy__blueScreen(): Tracy\BlueScreen
	{
		return Tracy\Debugger::getBlueScreen();
	}


	public function createServiceTracy__logger(): Tracy\ILogger
	{
		return Tracy\Debugger::getLogger();
	}


	public function createServiceTranslation__configCacheFactory(): Symfony\Component\Config\ConfigCacheFactory
	{
		return new Symfony\Component\Config\ConfigCacheFactory(true);
	}


	public function createServiceTranslation__fallbackResolver(): Contributte\Translation\FallbackResolver
	{
		return new Contributte\Translation\FallbackResolver;
	}


	public function createServiceTranslation__latte__extension(): Contributte\Translation\Latte\TranslatorExtension
	{
		return new Contributte\Translation\Latte\TranslatorExtension($this->getService('translation.translator'));
	}


	public function createServiceTranslation__latte__filters(): Contributte\Translation\Latte\Filters
	{
		return new Contributte\Translation\Latte\Filters($this->getService('translation.translator'));
	}


	public function createServiceTranslation__loaderNeon(): Contributte\Translation\Loaders\Neon
	{
		return new Contributte\Translation\Loaders\Neon;
	}


	public function createServiceTranslation__localeResolver(): Contributte\Translation\LocaleResolver
	{
		$service = new Contributte\Translation\LocaleResolver($this);
		$service->addResolver('Contributte\Translation\LocalesResolvers\Session');
		$service->addResolver('Contributte\Translation\LocalesResolvers\Router');
		$service->addResolver('Contributte\Translation\LocalesResolvers\Parameter');
		$service->addResolver('Contributte\Translation\LocalesResolvers\Header');
		return $service;
	}


	public function createServiceTranslation__localeResolverHeader(): Contributte\Translation\LocalesResolvers\Header
	{
		return new Contributte\Translation\LocalesResolvers\Header($this->getService('http.request'));
	}


	public function createServiceTranslation__localeResolverParameter(
	): Contributte\Translation\LocalesResolvers\Parameter
	{
		return new Contributte\Translation\LocalesResolvers\Parameter($this->getService('http.request'));
	}


	public function createServiceTranslation__localeResolverRouter(): Contributte\Translation\LocalesResolvers\Router
	{
		return new Contributte\Translation\LocalesResolvers\Router($this->getService('http.request'), $this->getService('01'));
	}


	public function createServiceTranslation__localeResolverSession(): Contributte\Translation\LocalesResolvers\Session
	{
		return new Contributte\Translation\LocalesResolvers\Session(
			$this->getService('http.response'),
			$this->getService('session.session'),
		);
	}


	public function createServiceTranslation__tracyPanel(): Contributte\Translation\Tracy\Panel
	{
		$service = new Contributte\Translation\Tracy\Panel($this->getService('translation.translator'));
		$service->addLocaleResolver($this->getService('translation.localeResolverSession'));
		$service->addLocaleResolver($this->getService('translation.localeResolverRouter'));
		$service->addLocaleResolver($this->getService('translation.localeResolverParameter'));
		$service->addLocaleResolver($this->getService('translation.localeResolverHeader'));
		$service->addResource(
			'C:\xampp\htdocs\web-project\jusu\app/lang\contributte_datagrid.en.neon',
			'en',
			'contributte_datagrid',
		);
		$service->addResource(
			'C:\xampp\htdocs\web-project\jusu\app/lang\contributte_datagrid.sk.neon',
			'sk',
			'contributte_datagrid',
		);
		$service->addResource('C:\xampp\htdocs\web-project\jusu\app/lang\messages.en.neon', 'en', 'messages');
		$service->addResource('C:\xampp\htdocs\web-project\jusu\app/lang\messages.sk.neon', 'sk', 'messages');
		return $service;
	}


	public function createServiceTranslation__translator(): Contributte\Translation\Translator
	{
		$service = new Contributte\Translation\Translator(
			$this->getService('translation.localeResolver'),
			$this->getService('translation.fallbackResolver'),
			'sk',
			'C:\xampp\htdocs\web-project\jusu/temp/cache/translation',
			true,
			[],
		);
		$service->setLocalesWhitelist(['sk', 'en', 'cs']);
		$service->setConfigCacheFactory($this->getService('translation.configCacheFactory'));
		$service->setFallbackLocales(['sk']);
		$service->returnOriginalMessage = true;
		$service->addLoader('neon', $this->getService('translation.loaderNeon'));
		$service->addResource(
			'neon',
			'C:\xampp\htdocs\web-project\jusu\app/lang\contributte_datagrid.en.neon',
			'en',
			'contributte_datagrid',
		);
		$service->addResource(
			'neon',
			'C:\xampp\htdocs\web-project\jusu\app/lang\contributte_datagrid.sk.neon',
			'sk',
			'contributte_datagrid',
		);
		$service->addResource('neon', 'C:\xampp\htdocs\web-project\jusu\app/lang\messages.en.neon', 'en', 'messages');
		$service->addResource('neon', 'C:\xampp\htdocs\web-project\jusu\app/lang\messages.sk.neon', 'sk', 'messages');
		return $service;
	}


	public function initialize(): void
	{
		// di.
		(function () {
			$this->getService('tracy.bar')->addPanel(new Nette\Bridges\DITracy\ContainerPanel($this));
		})();
		// http.
		(function () {
			$response = $this->getService('http.response');
			$response->setHeader('X-Powered-By', 'Nette Framework 3');
			$response->setHeader('Content-Type', 'text/html; charset=utf-8');
			$response->setHeader('X-Frame-Options', 'SAMEORIGIN');
			Nette\Http\Helpers::initCookie($this->getService('http.request'), $response);
		})();
		// php.
		(function () {
			ini_set('date.timezone', (string) ('Europe/Prague'));
		})();
		// session.
		(function () {
			$this->getService('session.session')->autoStart(false);
		})();
		// tracy.
		(function () {
			if (!Tracy\Debugger::isEnabled()) { return; }
			$logger = $this->getService('tracy.logger');
			$keysToHide = [];
			array_push(Tracy\Debugger::$keysToHide, ...$keysToHide);
			array_push(Tracy\Debugger::getBlueScreen()->keysToHide, ...$keysToHide);;
			if ($logger instanceof Tracy\Logger) $logger->mailer = [
				new Tracy\Bridges\Nette\MailSender(
					$this->getService('mail.mailer'),
					null,
					$this->getByType('Nette\Http\Request', false)?->getUrl()->getHost(),
				),
				'send',
			];
		})();
		$this->getService('tracy.bar')->addPanel($this->getService('translation.tracyPanel'));
	}


	/**
	 * @return mixed[]
	 */
	protected function getStaticParameters(): array
	{
		return [
			'appDir' => 'C:\xampp\htdocs\web-project\jusu\app',
			'wwwDir' => 'C:\xampp\htdocs\web-project\jusu\www',
			'vendorDir' => 'C:\xampp\htdocs\web-project\jusu\vendor',
			'rootDir' => 'C:\xampp\htdocs\web-project\jusu',
			'consoleMode' => false,
			'debugMode' => true,
			'productionMode' => false,
			'tempDir' => 'C:\xampp\htdocs\web-project\jusu/temp',
		];
	}


	protected function getDynamicParameter(string|int $key): mixed
	{
		return match($key) {
			'baseUrl' => trim($this->getByType('Nette\Http\IRequest')->getUrl()->getBaseUrl(), "/"),
			default => parent::getDynamicParameter($key),
		};
	}


	/**
	 * @return mixed[]
	 */
	public function getParameters(): array
	{
		array_map($this->getParameter(...), ['baseUrl']);
		return parent::getParameters();
	}
}

return 'Container_ae329c4532_c59dacee';
