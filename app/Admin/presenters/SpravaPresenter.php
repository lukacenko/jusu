<?php

declare(strict_types=1);

namespace AdminModule;

use Contributte\Datagrid\Column\Action\Confirmation\StringConfirmation;
use Contributte\Datagrid\Datagrid;
use Nette\Application\UI\Form;

class SpravaPresenter extends BasePresenter
{
    private $model;
    private $authenticator;
    private $id;

    public function inject(Todo\SpravaRepository $model, Todo\Authenticator $authenticator): void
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

    public function actionDetail($id): void
    {
        $this->id = $id;
        $this->template->detail = $this->model->ziskajdata($id);
    }

    public function actionDelete($id): void
    {
        $this->id = $id;
        if (isset($this->id)) {
            $this->model->deleteUser($id);
            $this->flashMessage($this->translator->translate('Úspešne zmazané'), 'success');
            $this->redirect('Sprava:default');
        } else {
            $this->redirect('this');
        }
    }

    public function actionUprav($id): void
    {
        $this->id = $id;
        if (isset($this->id)) {
            $this->setView('uprav');
        } else {
            $this->redirect('this');
        }
    }

    protected function createComponentGrid(string $name): Datagrid
    {
        $grid = new Datagrid($this, $name);
        $grid->setTranslator($this->translator);
        $grid->setPrimaryKey('id');
        $grid->setDataSource($this->model->zobrazUzivatelov());
        $grid->setItemsPerPageList([5, 10, 20, 50]);

        $grid->addColumnText('username', 'Username')
            ->setSortable()
            ->setFilterText();

        $grid->addColumnText('name', 'Meno')
            ->setSortable()
            ->setFilterText();

        $grid->addColumnText('priezvisko', 'Priezvisko')
            ->setSortable()
            ->setFilterText();

        $grid->addColumnText('email', 'E-mail')
            ->setSortable()
            ->setFilterText();

        $grid->addColumnText('opravnenie', 'Oprávnenie')
            ->setSortable()
            ->setFilterText();

        $grid->addAction('uprav', 'Editovať')
            ->setIcon('pencil')
            ->setClass('btn btn-sm btn-primary');

        $grid->addAction('delete', 'Vymazať')
            ->setIcon('trash')
            ->setClass('btn btn-sm btn-danger')
            ->setConfirmation(new StringConfirmation('Naozaj chcete vymazať užívateľa %s?', 'username'));

        return $grid;
    }

    protected function createComponentPridajPouzivatelaForm(): Form
    {
        $roles = [
            'admin' => 'Admin',
            'sefredaktor' => 'Šéfredaktor',
            'redaktor' => 'Redaktor',
            'spisovatel' => 'Spisovateľ',
        ];

        $form = new Form();
        $form->setTranslator($this->translator);

        $form->addText('name', 'Meno:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zvoľte meno užívateľa');

        $form->addText('priezvisko', 'Priezvisko:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zvoľte priezvisko užívateľa');

        $form->addSelect('opravnenie', 'Oprávnenie:', $roles)
            ->setHtmlAttribute('class', 'form-select')
            ->setRequired('Zvoľte oprávnenie nového užívateľa');

        $form->addEmail('email', 'E-Mail:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zvoľte E-mail nového užívateľa');

        $form->addText('username', 'Login:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zvoľte login nového užívateľa')
            ->addRule([$this, 'validateUsername'], 'Užívateľské meno už existuje, zadajte nové!');

        $form->addPassword('password', 'Heslo:')
            ->setHtmlAttribute('class', 'form-control')
            ->addRule(Form::MIN_LENGTH, 'Heslo musí mať aspoň %d znakov', 8)
            ->setRequired('Zvoľte heslo nového užívateľa');

        $form->addSubmit('send', 'Uložiť užívateľa')
            ->setHtmlAttribute('class', 'btn btn-primary mt-3');

        $form->onSuccess[] = [$this, 'spracujPridajPouzivatela'];
        $form->addProtection();

        return $form;
    }

    public function validateUsername($input): bool
    {
        return !$this->model->zistenieDuplicity($input);
    }

    public function spracujPridajPouzivatela(Form $form, \stdClass $values): void
    {
        $values->password = $this->authenticator->calculateHash($values->password);
        $this->model->ulozUzivatela($values);
        $this->flashMessage($this->translator->translate('Úspešne uložený užívateľ'), 'success');
        $this->redirect('Sprava:default');
    }

    protected function createComponentUpravPouzivatelaForm(): Form
    {
        $roles = [
            'admin' => 'Admin',
            'sefredaktor' => 'Šéfredaktor',
            'redaktor' => 'Redaktor',
            'spisovatel' => 'Spisovateľ',
        ];

        $data = $this->model->ziskajData($this->id);

        $form = new Form();
        $form->setTranslator($this->translator);

        $form->addText('name', 'Meno:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zvoľte meno užívateľa');

        $form->addText('priezvisko', 'Priezvisko:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zvoľte priezvisko užívateľa');

        $form->addSelect('opravnenie', 'Oprávnenie:', $roles)
            ->setHtmlAttribute('class', 'form-select')
            ->setRequired('Zvoľte oprávnenie užívateľa');

        $form->addEmail('email', 'E-Mail:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zvoľte email užívateľa');

        $form->addText('username', 'Login:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zvoľte login užívateľa');

        $form->addHidden('id')
            ->setDefaultValue($this->id);

        if ($data) {
            $form->setDefaults([
                'name' => $data['name'],
                'priezvisko' => $data['priezvisko'],
                'opravnenie' => $data['opravnenie'],
                'email' => $data['email'],
                'username' => $data['username'],
            ]);
        }

        $form->addSubmit('send', 'Uložiť zmeny')
            ->setHtmlAttribute('class', 'btn btn-primary mt-3');

        $form->onSuccess[] = [$this, 'upravPouzivatela'];
        $form->addProtection();

        return $form;
    }

    public function upravPouzivatela(Form $form, \stdClass $values): void
    {
        $this->model->uluzEditovaneData($values);
        $this->flashMessage($this->translator->translate('Úspešne uložený užívateľ'), 'success');
        $this->redirect('Sprava:default');
    }
}
