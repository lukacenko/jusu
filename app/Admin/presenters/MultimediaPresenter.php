<?php

declare(strict_types=1);

namespace AdminModule;

use Nette\Application\UI\Form;
use Nette\DI\Attributes\Inject;

class MultimediaPresenter extends BasePresenter
{
    #[Inject]
    public Todo\MultimediaRepository $model;

    #[Inject]
    public Todo\Authenticator $authenticator;

    private string $wwwDir;

    public function __construct(string $wwwDir = '')
    {
        parent::__construct();
        // Získa cestu k priečinku www (ak nie je predaná z configu, odvodí ju)
        //$this->wwwDir = $wwwDir !== '' ? $wwwDir : dirname(__DIR__, 2) . '/www';
        $this->wwwDir = $wwwDir !== '' ? $wwwDir : dirname(__DIR__, 3) . '\www';
        //dump($this->wwwDir);
        

    }        

    protected function startup(): void
    {
        parent::startup();
        if (!$this->getUser()->isLoggedIn()) {
            $this->redirect('Sign:in');
        }
    }
    public function actionDeletesubor(string $id): void
    {
        $cleanName = basename(str_replace('nbsp', '', $id));
        $filePath = $this->wwwDir . '/data/subory/' . $cleanName;

        if ($cleanName !== '' && is_file($filePath)) {
            unlink($filePath);
            $this->flashMessage($this->translator->translate('Úspešne zmazané'), 'success');
        } else {
            $this->flashMessage($this->translator->translate('Súbor sa nenašiel'), 'danger');
        }

        $this->redirect('Multimedia:default');
    }

    protected function createComponentUploadfilesForm(): Form
    {
        $form = new Form();
        $form->setTranslator($this->translator);

        $form->addMultiUpload('subor', 'Súbor(y):')
            ->setHtmlAttribute('class', 'form-control')
            ->setRequired('Vyberte aspoň jeden súbor');

        $form->addSubmit('upload', 'Nahrať súbory')
            ->setHtmlAttribute('class', 'btn btn-primary mt-3');

        $form->onSuccess[] = [$this, 'pridaniesuboru'];

        return $form;
    }

    public function pridaniesuboru(Form $form, \stdClass $values): void
    {
        $targetDir = $this->wwwDir . '/data/subory';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        foreach ($values->subor as $file) {
            if ($file->isOk()) {
                // Bezpečný názov súboru bez potreby PHP intl rozšírenia:
                $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file->getUntrustedName()));
                $file->move($targetDir . '/' . $safeName);
            }
        }

        $this->flashMessage($this->translator->translate('Úspešne uložené'), 'success');
        $this->redirect('this');
    }

    public function renderDefault(): void
    {
        $adresar = $this->wwwDir . '/data/subory';
        if (!is_dir($adresar)) {
            mkdir($adresar, 0775, true);
        }

        $vsetko = [];
        $polePdf = [];
        $poleJpg = [];
        $poleRar = [];

        $c = 1;
        $pdfi = 0;
        $rari = 0;
        $jpgi = 0;

        $vypis = opendir($adresar);
        if ($vypis !== false) {
            while (false !== ($file = readdir($vypis))) {
                if ($file === '.' || $file === '..') {
                    continue;
                }

                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                switch ($ext) {
                    case 'jpg':
                    case 'jpeg':
                        $jpgi++;
                        $ikona = 'jpg.png';
                        $poleJpg[$jpgi] = [
                            'obr' => 'icony/' . $ikona,
                            'file' => $file,
                            'id' => $jpgi,
                        ];
                        break;

                    case 'png':
                        $ikona = 'png.png';
                        break;

                    case 'txt':
                        $ikona = 'txt.png';
                        break;

                    case 'html':
                        $ikona = 'html.jpg';
                        break;

                    case 'pdf':
                        $ikona = 'pdf.jpg';
                        $polePdf[$pdfi] = [
                            'obr' => 'icony/' . $ikona,
                            'file' => $file,
                            'id' => $pdfi,
                        ];
                        $pdfi++;
                        break;

                    case 'rar':
                    case 'zip':
                        $ikona = 'rar.png';
                        $poleRar[$rari] = [
                            'obr' => 'icony/' . $ikona,
                            'file' => $file,
                            'id' => $rari,
                        ];
                        $rari++;
                        break;

                    case 'mp3':
                        $ikona = 'mp3.png';
                        break;

                    default:
                        $ikona = 'neznamy.jpg';
                        break;
                }

                $c++;
                $vsetko[$c] = [
                    'obr' => 'icony/' . $ikona,
                    'file' => $file,
                ];
            }
            closedir($vypis);
        }

        $this->template->vsetko = $vsetko;
        $this->template->pdf = $polePdf;
        $this->template->rar = $poleRar;
        $this->template->jpg = $poleJpg;
    }
}
