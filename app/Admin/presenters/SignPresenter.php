<?php

namespace AdminModule;

use Nette\Application\UI;

/**
 * Sign in/out presenters.
 */
class SignPresenter extends BasePresenter {

    public function actionDefault() {
        $this->getUser()->logout();
        $this->redirect('in');
    }

    // odhlasenie uzivatelov
    public function actionOut() {
        $this->getUser()->logout();
        $this->flashMessage('{_" Uspesne odhlaseny. "} ');
        $this->redirect('in');
    }

    // vytvorenie formularu pre prihlasovanie uzivatelov
    protected function createComponentSignInForm() {
        $form = new UI\Form;
    	$form->setTranslator($this->translator);
        $form->addText('username', 'Meno:')
                ->setRequired('Prosím zadaj tvoje meno.');

        $form->addPassword('password', 'Heslo:')
                ->setRequired('Prosím zadaj tvoje heslo.');

        $form->addCheckbox('remember', 'Zapamätať si ma');

        $form->addSubmit('send', 'Prihásiť sa');
        // call method signInFormSucceeded() on success
        $form->onSuccess[] = [$this, 'signInFormSucceeded'];
return $form;
    }

    // spracovanie prihlasenia uzivatelov
    public function signInFormSucceeded($form) {
        $values = $form->getValues();

        if ($values->remember) {
            $this->getUser()->setExpiration('+ 14 days', FALSE);
        } else {
            $this->getUser()->setExpiration('+ 20 minutes', TRUE);
        }

        try {
            $this->getUser()->login($values->username, $values->password);
        } catch (\Nette\Security\AuthenticationException $e) {
            $this->flashMessage(' {_" Zlé meno alebo heslo "}');
            $form->addError($e->getMessage());
            //$this->redirect('Sign:in');
            return;
        }
        // po uspesnom prihlaseny presmeruj na Homepage
        $this->redirect('Homepage:');
    }

}
