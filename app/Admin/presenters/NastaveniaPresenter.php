<?php

namespace AdminModule;

use Nette\Application\UI;

/**
 * Description of NastaveniaPresenter
 *
 * @author Lukacenko
 */
class NastaveniaPresenter extends BasePresenter {

    private $id;
    private $authenticator;
    private $model;
    private $taskRepository;

    public function inject(Todo\NastaveniaRepository $model, Todo\Authenticator $authenticator, Todo\Authenticator $taskRepository) {
        $this->model = $model;
        $this->authenticator = $authenticator;
        $this->taskRepository = $taskRepository;
    }

    // zisti ci je uzivatel prihlaseny
    protected function startup(): void {
        parent::startup();
        if (!$this->getUser()->isLoggedIn()) {
            $this->redirect('Sign:in');
        }
    }

    public function actionDefault() {
        
    }

    // vytvori formular pre meta udaje 
    protected function createComponentMetaUdajeForm() {
        $hlavna = true;
        $data = $this->model->ziskajData1();
        $form = new UI\Form;
        $form->setTranslator($this->translator);
        
        // klucove udaje stranky
        $form->addText('meta_autor_kluce', 'Kľúčové slová:')
            ->setDefaultValue($data['meta_autor_kluce'] ?? '');
            
        // autor stranky
        $form->addText('meta_autor', 'Autor:')
            ->setDefaultValue($data['meta_autor'] ?? '');
            
        // strucny popis tematiky stranky
        $form->addTextArea('meta_description', 'Popis stránky:')
            ->setDefaultValue($data['meta_description'] ?? '');
            
        $form->addHidden('meta_is_hlavna')
            ->setDefaultValue($hlavna);
            
        $form->addSubmit('send', 'Uložiť nastavenia');
        
        $form->onSuccess[] = [$this, 'Spracuj'];
        $form->addProtection();
        return $form;
    }

    // spracovanie pridania meta udajov
    public function Spracuj($form) {
        if ($form->isSuccess()) {
            $this->flashMessage('Úspešne uložené', 'success');
            $data = $form->getValues();
            $this->model->ulozmeta($data);
            $this->redirect('Homepage:default');
        } else {
            $form->addError('Vyskytla sa chyba pri odosielaní formulára');
        }
    }

}