<?php
declare(strict_types=1);

namespace App\View;

class AjaxView extends AppView
{
    public function initialize(): void
    {
        parent::initialize();

        $this->setLayout('ajax');
        $this->response = $this->response->withType('ajax');
    }
}
