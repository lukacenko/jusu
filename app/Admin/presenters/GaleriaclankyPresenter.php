<?php

declare(strict_types=1);

namespace AdminModule;

use Nette\Application\UI\Form;
use Nette\Utils\ArrayHash;
use Nette\Utils\Finder;

class GaleriaclankyPresenter extends BasePresenter
{
    private $id;
    private $authenticator;
    private $model;
    private $taskRepository;
    private $data_pre_form;
    private string $wwwDir;

    public function inject(
        Todo\GaleriaclankyRepository $model,
        Todo\Authenticator $authenticator,
        Todo\Authenticator $taskRepository
    ): void {
        $this->model = $model;
        $this->authenticator = $authenticator;
        $this->taskRepository = $taskRepository;
    }

    // Overenie prihlásenia a načítanie cesty k priečinku www
    protected function startup(): void
    {
        parent::startup();
        if (!$this->getUser()->isLoggedIn()) {
            $this->redirect('Sign:in');
        }
        $this->wwwDir = isset($_SERVER['SCRIPT_FILENAME'])
            ? dirname($_SERVER['SCRIPT_FILENAME'])
            : dirname(__DIR__, 3) . '/www';
    }

    // Editovanie galérie
    public function actionEditovat($id): void
    {
        $this->getSession('galeria')->id = $id;
        $this->id = $id;
        $this->data_pre_form = $this->model->upravaGalerie($this->id);
        $this->template->data_pre_form = $this->data_pre_form;
    }

    // Odstránenie celého priečinka/galérie
    private function deleteFolders(string $folder): void
    {
        if (!is_dir($folder)) {
            return;
        }
        foreach (Finder::find('*')->in($folder) as $key => $file) {
            if (is_dir($key)) {
                $this->deleteFolders($key);
                @rmdir($key);
            } else {
                @unlink($key);
            }
        }
        @rmdir($folder);
    }

    // Zmazanie celej galérie
    public function actionDelete($id): void
    {
        $folderPath = $this->wwwDir . '/data/galeriaClanky/' . $id;
        if (file_exists($folderPath)) {
            $this->deleteFolders($folderPath);
        }
        $this->model->odstranGaleriu($id);
        $this->flashMessage('Vymazané', 'success');
        $this->redirect('Galeriaclanky:zoznam');
    }

    // Akcia pre odstránenie 1 fotky
    public function actionDeletefoto($id): void
    {
        $this->model->odstranFotku($id);
        $galeriaId = $this->getSession('galeria')->id ?? null;
        if ($galeriaId) {
            $this->redirect('Galeriaclanky:editovat', $galeriaId);
        } else {
            $this->redirect('Galeriaclanky:zoznam');
        }
    }

    // AJAX signál na uloženie poradia fotografií (ak ho budete používať aj tu)
    public function handleOrderPages(): void
    {
        if (!$this->isAjax()) {
            $this->redirect('this');
        }

        $pagesRaw = $this->getHttpRequest()->getPost('pages');
        if ($pagesRaw) {
            parse_str($pagesRaw, $pageOrder);
            if (isset($pageOrder['page']) && is_array($pageOrder['page'])) {
                $this->model->zmenPoradieFotiek($pageOrder['page']);
                $this->sendJson(['status' => 'YES']);
            }
        }

        $this->sendJson(['status' => 'NO']);
    }

    // Formulár na pridanie galérie
    protected function createComponentXmlForm(): Form
    {
        $form = new Form();
        $form->setTranslator($this->translator);
        $form->getElementPrototype()->id('form');

        $form->addText('gallery_nazov', 'Názov galérie:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zadajte prosím názov galérie');

        $form->addSelect('id_clanku_galeria', 'Na ktorý článok:', $this->model->ziskajdata2() ?? [])
            ->setHtmlAttribute('class', 'form-select');

        $form->addMultiUpload('img', 'Súbor(y):')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Vyberte aspoň jednu fotografiu');

        $form->addSubmit('upload', 'Uložiť galériu')
            ->setHtmlAttribute('class', 'btn btn-primary');

        $form->onSuccess[] = [$this, 'pridavaniegalerie'];
        return $form;
    }

    // Spracovanie pridávania galérie
    public function pridavaniegalerie(Form $form, ArrayHash $values): void
    {
        $targetDir = $this->wwwDir . '/data/galeriaClanky/' . $values->id_clanku_galeria;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        foreach ($values->img as $file) {
            if ($file->isOK()) {
                $rawName = basename($file->getUntrustedName());
                $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', $rawName);
                $upload = '/data/galeriaClanky/' . $values->id_clanku_galeria . '/' . $name;
                $uploadImages = $this->wwwDir . $upload;

                $this->model->saveNewPage($values, $upload);
                $file->move($uploadImages);
                $this->flashMessage('Nahrané: ' . $name, 'success');
            }
        }
        $this->redirect('Galeriaclanky:editovat', $values->id_clanku_galeria);
    }

    // Formulár pre úpravu popisov pri fotografiách
    protected function createComponentUpravaForm(): Form
    {
        $form = new Form();
        $form->setTranslator($this->translator);

        foreach ($this->data_pre_form ?? [] as $v) {
            $form->addText((string) $v['id'], '')
                ->setHtmlAttribute('class', 'form-control')
                ->setDefaultValue($v['photo_caption'] ?? '');
        }

        $form->addSubmit('upload', 'Uložiť popisy')
            ->setHtmlAttribute('class', 'btn btn-primary');

        $form->onSuccess[] = [$this, 'upravaHotova'];
        return $form;
    }

    // Spracovanie úpravy popisov galérie
    public function upravaHotova(Form $form, ArrayHash $values): void
    {
        $this->model->upravapopisov($values);
        $this->flashMessage('Popisy boli uložené', 'success');
        $this->redirect('this');
    }

    // Formulár pre pridanie novej kategórie
    protected function createComponentPridajKategoriuForm(): Form
    {
        $form = new Form();
        $form->setTranslator($this->translator);

        $form->addText('category_name', 'Názov kategórie:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zadajte názov kategórie');

        $form->addText('poznamka', 'Popis:')
            ->setHtmlAttribute('class', 'form-control');

        $form->addSubmit('upload', 'Pridať')
            ->setHtmlAttribute('class', 'btn btn-primary');

        $form->onSuccess[] = [$this, 'pridaniekategoriu'];
        return $form;
    }

    // Spracovanie pridania kategórie
    public function pridaniekategoriu(Form $form, ArrayHash $values): void
    {
        $this->model->ulozenienovejkategorie($values);
        $this->flashMessage('Kategória bola pridaná', 'success');
        $this->redirect('this');
    }

    // Zobrazí zoznam galérií
    public function renderZoznam(): void
    {
        $this->template->zoznamgalerii = $this->model->zobrazGalerie();
    }
}
