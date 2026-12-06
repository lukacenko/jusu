<?php

declare(strict_types=1);

namespace App\Presentation\Front; // Ak používate starú štruktúru, nechajte tu: namespace FrontModule;

use Dibi\Connection;
use Nette\Application\UI\Presenter;
use Nette\Application\UI\Template;

abstract class BasePresenter extends Presenter
{
	private array $stranky = [];
	private array $meta_description = [];
	private array $meta_autor_kluce = [];
	private array $meta_autor = [];
	private array $kategorie = [];

	// Namiesto celého Containeru si vyžiadame priamo Dibi\Connection
	public function __construct(
		private Connection $connection,
	) {
		parent::__construct();
	}

	// Databázové dotazy patria v Nette do startup(), nie do __construct()
	protected function startup(): void
	{
		parent::startup();

		$zobraz = 1;
		$this->stranky = $this->connection->select('id, nazov, id_kat')
			->from('stranky')
			->where('viditelnost=%i', $zobraz)
			->orderBy('menu_order', 'asc')
			->fetchAll();

		$this->meta_description = $this->connection->select('meta_description')->from('meta_tag')->fetchAll();
		$this->meta_autor_kluce = $this->connection->select('meta_autor_kluce')->from('meta_tag')->fetchAll();
		$this->meta_autor = $this->connection->select('meta_autor')->from('meta_tag')->fetchAll();
		$this->kategorie = $this->connection->select('*')->from('hash')->orderBy('hash_id', 'DESC')->fetchAll();
	}

	// Správna hlavička pre nové Nette + náhrada za staré $baseUri
	protected function createTemplate(?string $class = null): Template
	{
		$template = parent::createTemplate($class);

		$template->stranky = $this->stranky;
		$template->meta_description = $this->meta_description;
		$template->meta_autor_kluce = $this->meta_autor_kluce;
		$template->meta_autor = $this->meta_autor;
		$template->kategorie = $this->kategorie;

		// Moderná náhrada za staré $this->context->parameters['baseUri']
		$template->baseUri = rtrim($this->getHttpRequest()->getUrl()->getBaseUrl(), '/');

		return $template;
	}
}
