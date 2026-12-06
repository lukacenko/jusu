<?php

declare(strict_types=1);

namespace AdminModule;

use Contributte\Datagrid\Column\Action\Confirmation\StringConfirmation;
use Contributte\Datagrid\Datagrid;
use Nette\Application\UI\Form;

class KategoriaPresenter extends BasePresenter
{
    private $id;
    private $authenticator;
    private $model;

    public function inject(Todo\KategorieRepository $model, Todo\Authenticator $authenticator): void
    {
        $this->model = $model;
        $this->authenticator = $authenticator;
    }

    protected function startup(): void
    {
        parent::startup();
        if (!$this->getUser()->isLoggedIn()) {
            $this->redirect('Sign:in');
        }
    }

    public function actionDelete($hash_id): void
    {
        $this->id = $hash_id;
        if (isset($this->id)) {
            $this->model->deleteKategoria($hash_id);
            $this->flashMessage($this->translator->translate('Úspešne vymazaná kategória'), 'success');
            $this->redirect('Kategoria:default');
        } else {
            $this->flashMessage($this->translator->translate('Kategória neexistuje'), 'danger');
            $this->redirect('Kategoria:default');
        }
    }

    public function actionEditovat($hash_id): void
    {
        $this->id = $hash_id;
        $this->setView('editovat');
        $post = $this->model->ziskajdata1($hash_id);
        if (!$post) {
            $this->flashMessage($this->translator->translate('Kategória neexistuje'), 'danger');
            $this->redirect('Kategoria:default');
        }
        $this['mojPrvyForm']->setDefaults($post->toArray());
    }

    protected function createComponentGrid(string $name): Datagrid
    {
        $grid = new Datagrid($this, $name);
        $grid->setTranslator($this->translator);
        $grid->setPrimaryKey('hash_id');
        $grid->setDataSource($this->model->zobraz_clanky());
        $grid->setItemsPerPageList([5, 10, 20, 50]);

        $grid->addColumnText('hash_id', 'Id')
            ->setSortable()
            ->setFilterText();

        $grid->addColumnText('hash_nazov', 'Názov')
            ->setSortable()
            ->setFilterText();

        $grid->addAction('editovat', 'Editovať')
            ->setIcon('pencil')
            ->setClass('btn btn-sm btn-primary');

        $grid->addAction('delete', 'Vymazať')
            ->setIcon('trash')
            ->setClass('btn btn-sm btn-danger')
            ->setConfirmation(new StringConfirmation('Naozaj chcete vymazať kategóriu %s?', 'hash_nazov'));

        return $grid;
    }

    protected function createComponentMojPrvyForm(): Form
    {
        $form = new Form();
        $form->setTranslator($this->translator);

        $form->addHidden('hash_id')
            ->setDefaultValue($this->id);

        $form->addText('hash_nazov', 'Názov')
            ->setHtmlAttribute('placeholder', 'Zadajte názov')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zadajte prosím názov');

        $form->addSubmit('send', 'Uložiť')
            ->setHtmlAttribute('class', 'btn btn-primary mt-3');

        $form->onSuccess[] = [$this, 'spracujMojForm'];
        $form->addProtection();

        return $form;
    }

    public function spracujMojForm(Form $form, \stdClass $values): void
    {
        if ($this->getParameter('hash_id')) {
            $this->model->editsave($values);
        } else {
            unset($values->hash_id);
            $this->model->saveKategoria($values);
        }

        $this->flashMessage($this->translator->translate('Úspešne uložená kategória'), 'success');
        $this->redirect('Kategoria:default');
    }

    public function ziskajdata2(): void
    {
        $this->template->clanky = $this->model->ziskajdata2();
    }

    public function renderPrehlad(): void
    {
        $this->template->clanky = $this->model->zobraz_clanky(
            $this->getUser()->getIdentity()->id,
            $this->getUser()->getIdentity()->name
        );
    }
}
