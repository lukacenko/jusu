<?php

namespace AdminModule;

use Nette\Application\UI;

/**
 * Homepage presenter.
 */
class HomepagePresenter extends BasePresenter {

    /** @var Todo\TaskRepository */
    private $id;
    private $authenticator;
    private $model;
    private $taskRepository;

    public function inject(Todo\HomepageRepository $model, Todo\Authenticator $authenticator, Todo\Authenticator $taskRepository): void {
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

    // posle do template udaje pre zobrazenie najnovsich clankov, straniek a uzivatelov
    public function renderDefault(): void {
        $this->template->stranky = $this->model->zobraz_najnovsie_stranky();
        $this->template->test = $this->model->zobraz_najnovsie_clanky();
        $this->template->autor = $this->model->zobraz_autorov();
    }

    public function renderStranky(): void {
        
    }

    /** @return Todo\TaskListControl */
    public function createComponentIncompleteTasks() {
        return new Todo\TaskListControl($this->taskRepository->findIncomplete(), $this->taskRepository);
    }

    /** @return Todo\TaskListControl */
    public function createComponentUserTasks() {
        $incomplete = $this->taskRepository->findIncompleteByUser($this->getUser()->getId());
        $control = new Todo\TaskListControl($incomplete, $this->taskRepository);
        $control->displayList = TRUE;
        $control->displayUser = FALSE;
        return $control;
    }

}
