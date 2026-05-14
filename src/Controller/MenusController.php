<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Locales Controller
 *
 * @property \App\Model\Table\LocalesTable $Locales
 */
class MenusController extends AppController
{

    public function index()
    {
        $dashboard = $this->Simcen->getDashboard($this->getAuthUser());
        $this->set(compact('dashboard'));
    }

    public function pulse()
    {
        $notifications = $this->Simcen->getNotifications($this->getAuthUser());
        $this->set(compact('notifications'));
        $this->set('_serialize', ['notifications']);
    }
}
