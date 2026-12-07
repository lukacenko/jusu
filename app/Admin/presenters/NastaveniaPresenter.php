<?php

declare(strict_types=1);

namespace AdminModule;

use Nette\Application\UI;

class NastaveniaPresenter extends BasePresenter
{
    private $authenticator;
    private $model;
    private $taskRepository;

    public function inject(
        Todo\NastaveniaRepository $model,
        Todo\Authenticator $authenticator,
        Todo\Authenticator $taskRepository
    ): void {
        $this->model = $model;
        $this->authenticator = $authenticator;
        $this->taskRepository = $taskRepository;
    }

    // Zistí, či je používateľ prihlásený
    protected function startup(): void
    {
        parent::startup();
        if (!$this->getUser()->isLoggedIn()) {
            $this->redirect('Sign:in');
        }
    }

    public function actionDefault(): void
    {
    }

    // Vytvorí formulár pre meta údaje
    protected function createComponentMetaUdajeForm(): UI\Form
    {
        $form = new UI\Form();
        $form->setTranslator($this->translator);

        // Kľúčové údaje stránky
        $form->addText('meta_autor_kluce', 'Kľúčové slová:');

        // Autor stránky
        $form->addText('meta_autor', 'Autor:');

        // Stručný popis tematiky stránky
        $form->addTextArea('meta_description', 'Popis stránky:');

        $form->addHidden('meta_is_hlavna', '1');

        $form->addSubmit('send', 'Uložiť nastavenia');

        // Načítanie a predvyplnenie hodnôt z databázy
        $data = $this->model->ziskajData1();
        if ($data) {
            $form->setDefaults($data);
        }

        $form->onSuccess[] = [$this, 'spracuj'];
        $form->addProtection();
        return $form;
    }

    // Spracovanie uloženia meta údajov
    public function spracuj(UI\Form $form, \Nette\Utils\ArrayHash $values): void
    {
        $this->model->ulozmeta($values);
        $this->flashMessage($this->translator->translate('Úspešne uložené'), 'success');
        $this->redirect('this');
    }
}