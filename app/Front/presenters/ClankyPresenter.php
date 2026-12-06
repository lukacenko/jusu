<?php

declare(strict_types=1);

namespace App\Presentation\Front;

use App\Components\VisualPaginator;
use App\Model\ClankyRepository;
use App\Presentation\Front\BasePresenter;

final class ClankyPresenter extends BasePresenter
{
	private ClankyRepository $model;
	private mixed $id = null;

	public function injectClankyRepository(ClankyRepository $model): void
	{
		$this->model = $model;
	}

	protected function createComponentPaginator(): VisualPaginator
	{
		$visualPaginator = new VisualPaginator();
		$visualPaginator->getPaginator()->itemsPerPage = 10;
		return $visualPaginator;
	}

	public function renderDefault(?int $id = null): void
	{
		$this->template->anyVariable = 'any value';
		$paginator = $this['paginator']->getPaginator();
		$paginator->itemCount = count($this->model->findIncomplete($id));

		if ($this->model->getStranka($id) == false && count($this->model->dajClanky($id, $paginator->offset, $paginator->itemsPerPage)) == 0) {
			$this->redirect('Homepage:default');
		}

		$this->template->clanky = $this->model->dajClanky($id, $paginator->offset, $paginator->itemsPerPage);
		$this->template->text = $this->model->getStranka($id);
		$this->template->strankaNazov = $this->model->getStrankanazov($id);
		$this->template->test = $this->model->zobraz_meta_key();
	}

	public function renderFilter(mixed $id): void
	{
		$this->template->clanky_filter = $this->model->zobraz_hash($id);
	}

	public function renderDetail(int $id): void
	{
		if (count($this->model->zobrazclanokdetail($id)) == 0) {
			$this->redirect('Homepage:default');
		}
		$this->template->clanky = $this->model->zobrazclanokdetail($id);
	}

	public function actionDetail(int $id): void
	{
		$this->id = $id;
		$this->template->data_pre_form = $this->model->upravaGalerie($this->id);
		$this->setView('detail');
	}
}
