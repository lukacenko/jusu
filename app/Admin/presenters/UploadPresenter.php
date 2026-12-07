<?php

namespace AdminModule;

/**
 * Homepage presenter.
 */
use Nette\Application\UI;
use Nette\Application\UI\Form;
use Nette\Forms\Controls\UploadControl;
use Nette\Utils\Finder;

// vytvorenie galerie 
class UploadPresenter extends BasePresenter {

    private $id;
    private $authenticator;
    private $model;
    private $taskRepository;
    private $data_pre_form;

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

        // DOBRE (použije priamo parameter $id alebo metódu getParameter):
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
	
		if (file_exists($this->context->parameters['wwwDir'] . "/data/galeria/" . $id)){
        $this->deleteFolders($this->context->parameters['wwwDir'] . "/data/galeria/" . $id);
		}
        $this->model->odstranGaleriu($id);
        $this->flashMessage('{_" Vymazane "}', 'success');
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
        //      $form->addUpload('img', 'Subor:');
        $form->addText('gallery_nazov', 'Názov galerie: ', 50)->setRequired('Zadejte prosím názov kategorie');
        $data = $this->model->zobrazKategorie();
        $form->addSelect('photo_category', 'Kategoria:', $data)->setRequired('Vyberte kategoriu');
        $form->addUpload('img', 'Soubor(y):', TRUE);
        $obr = $this->getHttpRequest()->getUrl()->getBasePath();
        $form->addImage('upload', $obr . 'road_web/images/ikonky/icon_save.png');
        $form->onSuccess[] = [$this, 'pridavaniegalerie'];
        return $form;
    }

// Spracovanie pridavania galerie
public function pridavaniegalerie(Form $form) {
    $values = get_object_vars($form->getValues());
    $files = $form['img']->getValue();
    $path = $this->context->parameters['wwwDir'];

    foreach ($files as $file) {
        if ($file->isOK()) {
            $name = $file->getName();
            $upload = "/data/galeria/" . $values['photo_category'] . "/" . $name;
            $upload_images = $path . $upload;
            
            $this->model->saveNewPage($form->getValues(), $upload);
            $file->move($upload_images);
            
            $this->flashMessage($upload, 'success');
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
        foreach ($values as $h => $k) {
            
        }
        $this->model->upravapopisov($values);
        $this->redirect('this');
    }
    
public function zmenPoradieFotiek(array $poradie): void
{
    foreach ($poradie as $pozicia => $id) {
        $this->database->table('gallery_photos')
            ->where('id', (int) $id)
            ->update(['pozicia' => (int) $pozicia]);
    }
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
        //$this->template->zobrazpocet = $this->model->zobrazPocet();
    }

}
