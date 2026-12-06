<?php
declare(strict_types=1);

namespace AdminModule;

use Contributte\Datagrid\Datagrid;
use Nette\Application\Responses\JsonResponse;
use Nette\Application\UI\Form;

class StrankaPresenter extends BasePresenter
{
    private ?int $id = null;
    private Todo\StrankaRepository $model;
    private Todo\Authenticator $authenticator;
    private string $wwwDir;

    // Nette automaticky zavolá každú verejnú metódu začínajúcu na "inject"
    public function injectDependencies(Todo\StrankaRepository $model, Todo\Authenticator $authenticator): void
    {
        $this->model = $model;
        $this->authenticator = $authenticator;
        // Zistí cestu k priečinku www bez použitia $this->context
        $this->wwwDir = dirname($_SERVER['SCRIPT_FILENAME']);
    }

    // Zistí, či je užívateľ prihlásený
    protected function startup(): void
    {
        parent::startup();
        if (!$this->getUser()->isLoggedIn()) {
            $this->redirect('Sign:in');
        }
    }

    // Vymaže zvolenú stránku
    public function actionDelete(int $id): void
    {
        $this->model->deleteStranka($id);
        $this->flashMessage('Úspešne zmazaná stránka', 'success');
        $this->redirect('Stranka:default');
    }

    
       // Spracovanie nahrávania obrázkov priamo cez CKEditor (drag & drop alebo tlačidlo obrázka)
    public function handleUploadImage(): void
    {
        $file = $this->getHttpRequest()->getFile('upload');

        if ($file && $file->isOk() && $file->isImage()) {
            $uploadDir = $this->wwwDir . '/data/subory/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $name = $file->getSanitizedName();
            $file->move($uploadDir . $name);

            $basePath = $this->getHttpRequest()->getUrl()->getBasePath();
            $url = $basePath . 'data/subory/' . $name;

            $this->sendResponse(new JsonResponse([
                'uploaded' => 1,
                'fileName' => $name,
                'url' => $url,
            ]));
        }

        $this->sendResponse(new JsonResponse([
            'uploaded' => 0,
            'error' => ['message' => 'Obrázok sa nepodarilo nahrať.'],
        ]));
    }

    // Vytvorí formulár pre upload súboru do multimédií
    protected function createComponentUploadfilesForm(): Form
    {
        $form = new Form;
        if (isset($this->translator)) {
            $form->setTranslator($this->translator);
        }
        $form->addMultiUpload('subor', 'Súbor(y):');
        $form->addSubmit('upload', 'Nahrať súbor');
        $form->onSuccess[] = [$this, 'pridaniesuboru'];
        return $form;
    }

    // Spracovanie pridania súboru do multimédií
    public function pridaniesuboru(Form $form, \stdClass $data): void
    {
        $files = $data->subor;
        $uploadDir = $this->wwwDir . '/data/subory/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        foreach ($files as $file) {
            if ($file->isOk()) {
                $file->move($uploadDir . $file->getSanitizedName());
            }
        }
        $this->flashMessage('Úspešne uložené', 'success');
        $this->redirect('this');
    }

    // Formulár pre pridanie alebo editovanie stránky (nastavený presne ako v článkoch)
    protected function createComponentMojPrvyForm(): Form
    {
        $countries = [
            1 => 'Áno',
            0 => 'Nie',
        ];

        $form = new Form;
        if (isset($this->translator)) {
            $form->setTranslator($this->translator);
        }

        $form->addHidden('id')
            ->setDefaultValue($this->id);

        $form->addText('nazov', 'Názov:')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Zadajte prosím názov');

        $form->addSelect('id_kat', 'Kategória (názov v menu):', $this->model->ziskajKategorie() ?? [])
            ->setHtmlAttribute('class', 'form-select')
            ->setRequired('Vyberte prosím kategóriu');

        $form->addText('autor', 'Autor:')
            ->setDefaultValue($this->getUser()->getIdentity()?->name ?? '')
            ->setHtmlAttribute('class', 'form-control')
            ->setHtmlAttribute('readonly', 'readonly');

        $form->addSelect('viditelnost', 'Zobrazovať v menu ?:', $countries)
            ->setHtmlAttribute('class', 'form-select');

        // Nastavené presne ako v článkoch (id="editor1")
        $form->addTextArea('text', 'Text:')
            ->setHtmlAttribute('id', 'editor1');

        $form->addSubmit('send', 'Uložiť stránku')
            ->setHtmlAttribute('class', 'btn btn-primary');

        $form->onSuccess[] = [$this, 'spracujPridajStranku'];
        $form->addProtection();

        return $form;
    }


    public function actionEditovat(int $id): void
    {
        $this->id = $id;
        $this->setView('edituj');
        $data = $this->model->ziskaj_data($id);
        if (!$data) {
            $this->flashMessage('Stránka neexistuje', 'error');
            $this->redirect('Stranka:default');
        }

        // Prevod z Dibi\Row na pole
        $defaults = (array) $data;

        // Odkódovanie B64:, ak je text v databáze uložený ako B64:...
        foreach ($defaults as $key => $val) {
            if (is_string($val) && str_starts_with($val, 'B64:')) {
                $decoded = base64_decode(substr($val, 4), true);
                if ($decoded !== false) {
                    $defaults[$key] = $decoded;
                }
            }
        }

        $this['mojPrvyForm']->setDefaults($defaults);
    }
    // Spracovanie formulára (1:1 podľa ClankyPresenter vrátane B64 dekódovania)
   public function spracujPridajStranku(Form $form, \stdClass $values): void
    {
        // Odkóduje všetky polia zakódované cez JS (B64:...)
        foreach ($values as $key => $val) {
            if (is_string($val) && str_starts_with($val, 'B64:')) {
                $decoded = base64_decode(substr($val, 4), true);
                if ($decoded !== false) {
                    $values->$key = $decoded;
                }
            }
        }

        $id = $this->getParameter('id') ?: $values->id;
        if ($id) {
            $values->id = (int) $id;
            $this->model->editsave($values);
        } else {
            unset($values->id);
            $this->model->pridajStranku($values);
        }

        $this->flashMessage('Úspešne uložené', 'success');
        $this->redirect('Stranka:default');
    }

    // Vytvorí grid zo zoznamu stránok
    protected function createComponentGrid(string $name): Datagrid
    {
        $grid = new Datagrid($this, $name);
        if (isset($this->translator)) {
            $grid->setTranslator($this->translator);
        }
        $grid->setDefaultPerPage(5);
        $grid->setDataSource($this->model->zobrazStranky());

        $grid->addAction('editovat', 'Editovať')
            ->setIcon('pencil');
        $grid->addAction('delete', 'Vymazať');

        $grid->addFilterText('nazov', 'Názov');
        $grid->addFilterText('datum', 'Dátum');
        $grid->addFilterText('kategoria_nazov', 'Kategória', 'kategoria.kategoria');
        $grid->addFilterText('autor', 'Autor');
        $grid->addFilterText('viditelnost', 'Viditeľnosť');

        $grid->addColumnText('nazov', 'Názov');
        $grid->addColumnText('datum', 'Dátum');
        $grid->addColumnText('kategoria_nazov', 'Kategória');
        $grid->addColumnText('autor', 'Autor');
        $grid->addColumnText('viditelnost', 'Viditeľnosť');

        return $grid;
    }

    public function renderDefault(): void
    {
        $this->template->stranky = $this->model->zobrazStranky();
        $list = [];
        $result = $this->model->zobraz_menu_usporiadane();
        foreach ($result as $data) {
            $list[] = $data;
        }
        $this->template->list = $list;
    }

    public function renderMenu(): void
    {
        $list = [];
        $result = $this->model->zobraz_menu_usporiadane();
        foreach ($result as $data) {
            $list[] = $data;
        }
        $this->template->list = $list;
    }

    public function renderPridaj(): void
    {
        $this->nacitajSuboryDoSablony();
    }

    public function renderEdituj(): void
    {
        $this->nacitajSuboryDoSablony();
    }

    // Pomocná metóda pre načítanie súborov do modálneho okna
    private function nacitajSuboryDoSablony(): void
    {
        $adresar = $this->wwwDir . '/data/subory';
        $vsetko = [];
        $pole_pdf = [];
        $pole_jpg = [];
        $pole_rar = [];

        if (!is_dir($adresar)) {
            $this->template->vsetko = $vsetko;
            $this->template->pdf = $pole_pdf;
            $this->template->rar = $pole_rar;
            $this->template->jpg = $pole_jpg;
            return;
        }

        $vypis = opendir($adresar);
        $c = 0;
        $pdfi = 0;
        $rari = 0;
        $jpgi = 0;

        while (false !== ($file = readdir($vypis))) {
            if ($file !== '.' && $file !== '..') {
                $typ = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                switch ($typ) {
                    case 'jpg':
                    case 'jpeg':
                        $icona = 'jpg.png';
                        $pole_jpg[$jpgi] = [
                            'obr' => 'icony/' . $icona,
                            'file' => $file,
                            'id' => $jpgi,
                        ];
                        $jpgi++;
                        break;
                    case 'png':
                        $icona = 'png.png';
                        break;
                    case 'txt':
                        $icona = 'txt.png';
                        break;
                    case 'html':
                        $icona = 'html.jpg';
                        break;
                    case 'pdf':
                        $icona = 'pdf.jpg';
                        $pole_pdf[$pdfi] = [
                            'obr' => 'icony/' . $icona,
                            'file' => $file,
                            'id' => $pdfi,
                        ];
                        $pdfi++;
                        break;
                    case 'rar':
                        $icona = 'rar.png';
                        $pole_rar[$rari] = [
                            'obr' => 'icony/' . $icona,
                            'file' => $file,
                            'id' => $rari,
                        ];
                        $rari++;
                        break;
                    case 'mp3':
                        $icona = 'mp3.png';
                        break;
                    default:
                        $icona = 'neznamy.jpg';
                        break;
                }

                $vsetko[$c] = [
                    'obr' => 'icony/' . $icona,
                    'file' => $file,
                ];
                $c++;
            }
        }
        closedir($vypis);

        $this->template->vsetko = $vsetko;
        $this->template->pdf = $pole_pdf;
        $this->template->rar = $pole_rar;
        $this->template->jpg = $pole_jpg;
    }
}