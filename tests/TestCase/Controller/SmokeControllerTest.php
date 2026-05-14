<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestCase;

class SmokeControllerTest extends IntegrationTestCase
{
    public function testLoginPageLoads(): void
    {
        $this->get('/');

        $this->assertResponseOk();
        $this->assertResponseContains('Bienvenido de nuevo');
    }

    public function testPanelRedirectsWhenUserIsAnonymous(): void
    {
        $this->get('/panel');

        $this->assertRedirect(['controller' => 'Users', 'action' => 'login']);
    }

    public function testPanelLoadsWithAuthenticatedSession(): void
    {
        if (!$this->canReachDatabase()) {
            $this->markTestSkipped('La conexion MySQL no esta disponible en este entorno de pruebas.');
        }

        $this->session([
            'Auth.User' => [
                'id' => 1,
                'username' => 'admin',
                'nombre' => 'Administrador',
                'role_id' => 1,
                'area_id' => 1,
                'tipousuario_id' => 1,
            ],
        ]);

        $this->get('/panel');

        $this->assertResponseOk();
        $this->assertResponseContains('SIMCEN');
    }

    public function testPulseEndpointReturnsJsonForAuthenticatedSession(): void
    {
        $this->configRequest([
            'headers' => ['Accept' => 'application/json'],
        ]);
        $this->session([
            'Auth.User' => [
                'id' => 1,
                'username' => 'admin',
                'nombre' => 'Administrador',
                'role_id' => 1,
                'area_id' => 1,
                'tipousuario_id' => 1,
            ],
        ]);

        $this->get('/menus/pulse.json');

        $this->assertResponseOk();
        $this->assertContentType('application/json');
    }

    protected function canReachDatabase(): bool
    {
        try {
            ConnectionManager::get('default')->execute('SELECT 1');
            return true;
        } catch (\Throwable $exception) {
            return false;
        }
    }
}
