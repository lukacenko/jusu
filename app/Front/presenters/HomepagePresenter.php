<?php

declare(strict_types=1);
namespace App\Presentation\Front;
//namespace App\Presentation\Front\Homepage;


use App\Presentation\Front\BasePresenter;
use App\Model\HomepageRepository;
use App\Components\VisualPaginator;


final class HomepagePresenter extends BasePresenter
{
	private HomepageRepository $model;

	// Metóda sa MUSÍ volať inject + názov (nie len inject()), aby ju Nette zavolalo
	public function injectHomepageRepository(HomepageRepository $model): void
	{
		$this->model = $model;
	}

	protected function createComponentPaginator(): VisualPaginator
	{
		$visualPaginator = new VisualPaginator();
                $visualPaginator->getPaginator()->itemsPerPage = 3; // v ClankyPresenter 10
		return $visualPaginator;
	}

	public function renderDefault(?int $id = null): void
	{
		$this->template->anyVariable = 'any value';

		$paginator = $this['paginator']->getPaginator();
		$paginator->itemCount = count($this->model->findIncomplete($id));

		$this->template->clanky = $this->model->dajClanky($id, $paginator->offset, $paginator->itemsPerPage);
		$this->template->test = $this->model->zobraz_meta_key();
		$this->template->kategorie = $this->model->zobraz_kategorie();
	}
}
