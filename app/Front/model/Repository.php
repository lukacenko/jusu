<?php

declare(strict_types=1);

namespace App\Model;

use Dibi\Connection;
use Nette\SmartObject;

abstract class Repository
{
	use SmartObject;

	// POZOR: V novom Dibi je to Dibi\Connection (nie DibiConnection!)
	public function __construct(
		protected Connection $connection,
	) {
	}

	public function zobrazMenu(): array
	{
		return $this->connection->select('nazov')->from('stranky')->fetchAll();
	}

	public function zobraz_meta_autor(): array
	{
		return $this->connection->select('meta_autor')->from('meta_tag')->fetchAll();
	}

	public function zobraz_meta_key(): array
	{
		return $this->connection->select('meta_autor_kluce')->from('meta_tag')->fetchAll();
	}

	public function zobraz_meta_text(): array
	{
		return $this->connection->select('meta_description')->from('meta_tag')->fetchAll();
	}

	public function zobraz_kategorie(): array
	{
		return $this->connection->select('*')->from('hash')->orderBy('hash_id', 'DESC')->fetchAll();
	}
}
