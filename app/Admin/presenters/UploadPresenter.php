<?php

namespace AdminModule;

use Nette\Application\UI\Form;
use Nette\Utils\Finder;

// vytvorenie galerie 
class UploadPresenter extends BasePresenter {

    private $id;
    private $authenticator;
    private $model;
    private $taskRepository;
    private $data_pre_form;

    private function getWwwDir(): string
    {
        return dirname(__DIR__, 3) . '/www';
    }

    public function inject(Todo\UploadRepository $model, Todo\Authenticator $authenticator, Todo\Authenticator $taskRepository) {
        $this->model = $model;
        $this->authenticator = $authenticator;
        $this->taskRepository = $taskRepository;
    }

    // overenie ci je uzivatel prihlaseny
    protected function startup(): void
    {
        parent::startup();
        if (!$this->getUser()->isLoggedIn()) {
            $this->redirect('Sign:in');
        }
    }

    // editovanie galerie
    public function actionEditovat($id) {
        $_SESSION['test'] = $this->getParameter('id');
        $this->id = $id;
        $this->data_pre_form = $this->model->upravaGalerie($this->id);
        $this->createComponentUpravaForm($this->data_pre_form);
        $this->template->data_pre_form = $this->data_pre_form;
        $this->setView('editovat');
    }

    // odstranenie celeho priecinku/galerie
    private function deleteFolders($folder) {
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

    // zmazanie celej galerie
    public function actionDelete($id) {
        $folder = $this->getWwwDir() . "/data/galeria/" . $id;
        if (file_exists($folder)) {
            $this->deleteFolders($folder);
        }

        $this->model->odstranGaleriu($id);
        $this->flashMessage($this->translator->translate('Vymazane'), 'success');
        $this->redirect('Upload:zoznam');
    }

    // akcia pre odstranenie 1 fotky 
    public function actionDeletefoto($id) {
        $this->model->odstranFotku($id);
        $this->redirect("Upload:editovat", $_SESSION['test']);
    }

// Formular na pridanie galerie
    protected function createComponentXmlForm() {
        $form = new Form();
        $form->setTranslator($this->translator);
        $form->getElementPrototype()->id('form');
        $form->addText('gallery_nazov', 'Názov galerie: ', 50)->setRequired('Zadejte prosím názov kategorie');
        $data = $this->model->zobrazKategorie();
        $form->addSelect('photo_category', 'Kategoria:', $data)->setRequired('Vyberte kategoriu');

        // OPRAVA: v Nette 3+ sa pre viac súborov používa addMultiUpload
        $form->addMultiUpload('img', 'Soubor(y):')
            ->setRequired('Vyberte aspoň jednu fotografiu');

        $obr = $this->getHttpRequest()->getUrl()->getBasePath();
        $form->addImage('upload', $obr . 'road_web/images/ikonky/icon_save.png');
        $form->onSuccess[] = [$this, 'pridavaniegalerie'];
        return $form;
    }

    // Spracovanie pridavania galerie
    public function pridavaniegalerie(Form $form) {
        // Namiesto $file->getSanitizedName() použite toto:

        $values = $form->getValues('array');
        $files = $values['img']; // pri addMultiUpload je to priamo pole FileUpload objektov
        $path = $this->getWwwDir();

        // Vytvorí priečinok pre kategóriu, ak ešte neexistuje
        $targetDir = $path . "/data/galeria/" . $values['photo_category'];
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        foreach ($files as $file) {
            if ($file->isOK()) {
                $rawName = basename($file->getUntrustedName());
                $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', $rawName);
                $upload = "/data/galeria/" . $values['photo_category'] . "/" . $name;
                $upload_images = $path . $upload;

                $this->model->saveNewPage($values, $upload);
                $file->move($upload_images);

                $this->flashMessage('Nahraté: ' . $name, 'success');
            }
        }

        $this->redirect("Upload:editovat", $values['photo_category']);
    }

    // vytvorenie formularu pre upravu popisov pri fotografiach - uprava galerie
    protected function createComponentUpravaForm() {
        $form = new Form();
        $form->setTranslator($this->translator);
        foreach ($this->data_pre_form as $k => $v) {
            $form->addText($v['id'], '', 15)->setDefaultValue($v['photo_caption']);
        }
        $obr = $this->getHttpRequest()->getUrl()->getBasePath();
        $form->addImage('upload', $obr . 'road_web/images/ikonky/icon_save.png');
        $form->onSuccess[] = [$this, 'upravaHotova'];
        return $form;
    }

    // spracovanie upravy galerie
    public function upravaHotova(Form $form) {
        $values = $form->getValues();
        $this->model->upravapopisov($values);
        $this->redirect('this');
    }

    // AJAX signál na uloženie poradia fotografií v galérii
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

    // vytvorenie formularu pre pridanie novej kategorie
    protected function createComponentPridajKategoriuForm() {
        $form = new Form();
        $form->setTranslator($this->translator);
        $form->addText('category_name', 'Názov kategorie: ', 20);
        $form->addText('poznamka', 'Popis: ', 20);
        $form->addSubmit('upload', 'Pridaj')->setAttribute('id', 'button');
        $form->onSuccess[] = [$this, 'pridaniekategoriu'];
        return $form;
    }

    // spracovanie pridania galerie    
    public function pridaniekategoriu(Form $form) {
        $values = $form->getValues();
        $this->model->ulozenienovejkategorie($values);
        $this->redirect('this');
    }

    // zobrazi galerie
    public function renderZoznam() {
        $this->template->zoznamgalerii = $this->model->zobrazGalerie();
    }

}
