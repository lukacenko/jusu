<?php

declare(strict_types=1);

namespace App\Components;

use Nette\Application\Attributes\Persistent;
use Nette\Application\UI\Control;
use Nette\Utils\Paginator;

final class VisualPaginator extends Control
{
	#[Persistent]
	public int $page = 1;

	private ?Paginator $paginator = null;

	public function getPaginator(): Paginator
	{
		if ($this->paginator === null) {
			$this->paginator = new Paginator();
		}
		return $this->paginator;
	}

	public function loadState(array $params): void
	{
		parent::loadState($params);
		$this->getPaginator()->page = $this->page;
	}

	public function render(): void
	{
		$paginator = $this->getPaginator();
		if ($paginator->pageCount < 2) {
			$steps = [$paginator->page];
		} else {
			$arr = range(max($paginator->firstPage, $paginator->page - 3), min($paginator->lastPage, $paginator->page + 3));
			$count = 4;
			$quotient = ($paginator->pageCount - 1) / $count;
			for ($i = 0; $i <= $count; $i++) {
				$arr[] = (int) (round($quotient * $i) + $paginator->firstPage);
			}
			sort($arr);
			$steps = array_values(array_unique($arr));
		}

		$this->template->steps = $steps;
		$this->template->paginator = $paginator;
		$this->template->setFile(__DIR__ . '/VisualPaginator.latte');
		$this->template->render();
	}
}