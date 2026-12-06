<?php

declare(strict_types=1);

namespace App\Presentation\Front\Galeria;

use App\Model\GaleriaRepository;
use App\Presentation\Front\BasePresenter;

final class GaleriaPresenter extends BasePresenter
{
	private GaleriaRepository $model;
	private mixed $id = null;

	public function injectGaleriaRepository(GaleriaRepository $model): void
	{
		$this->model = $model;
	}

	public function actionZobraz(int $id): void
	{
		$this->id = $id;
		$this->template->data_pre_form = $this->model->upravaGalerie($this->id);
		$this->setView('zobrazgaleriu');
	}

	public function renderDefault(): void
	{
		$this->template->zoznamgalerii = $this->model->zobrazGalerie();
	}
}