<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Datasource\ConnectionManager;
use Cake\Event\EventInterface;
use Cake\Mailer\Mailer;

class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('RequestHandler');
        $this->loadComponent('Flash');
        $this->loadComponent('Simcen');
    }

    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        $publicActions = [
            'Users' => ['login', 'logout'],
        ];

        $controller = $this->getName();
        $action = $this->getRequest()->getParam('action');

        if (isset($publicActions[$controller]) && in_array($action, $publicActions[$controller], true)) {
            return null;
        }

        if (!$this->getAuthUser()) {
            $this->Flash->error(__('Debe autenticarse para acceder al sistema.'));
            return $this->redirect(['controller' => 'Users', 'action' => 'login']);
        }

        if (!$this->isAuthorizedRequest()) {
            $this->Flash->error(__('Su rol no tiene permisos para acceder a esa opcion.'));
            return $this->redirect(['controller' => 'Menus', 'action' => 'index']);
        }

        return null;
    }

    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $user = $this->getAuthUser();
        $this->set('systemContext', $this->Simcen->getSystemContext($user, $this->getRequest()));
        $this->set('authUser', $user);
        $this->set('pageTitle', $this->resolvePageTitle());

        if ($this->viewBuilder()->getOption('serialize') === null) {
            $contentType = (string)$this->getResponse()->getHeaderLine('Content-Type');
            if (strpos($contentType, 'application/json') !== false || strpos($contentType, 'application/xml') !== false) {
                $this->viewBuilder()->setOption('serialize', true);
            }
        }
    }

    protected function getAuthUser(?string $field = null)
    {
        $user = $this->getRequest()->getSession()->read('Auth.User');
        if ($field === null || !$user) {
            return $user;
        }

        return isset($user[$field]) ? $user[$field] : null;
    }

    protected function setAuthUser(array $user): void
    {
        $this->getRequest()->getSession()->write('Auth.User', $user);
    }

    protected function clearAuthUser(): void
    {
        $this->getRequest()->getSession()->delete('Auth.User');
    }

    public function isAuthorized(): bool
    {
        return true;
    }

    protected function isAuthorizedRequest(): bool
    {
        $user = $this->getAuthUser();
        if (!$user) {
            return false;
        }

        $controller = $this->getName();
        $action = (string)$this->getRequest()->getParam('action');
        $roleId = (int)$user['role_id'];

        $commonControllers = ['Menus'];
        $commonUserActions = ['logout', 'cambiarmipass', 'editpass'];

        if (in_array($controller, $commonControllers, true)) {
            return true;
        }

        if ($controller === 'Users' && in_array($action, $commonUserActions, true)) {
            return true;
        }

        $rolePermissions = [
            1 => [
                'Users',
                'Trazas',
                'Backups',
                'Acciones',
                'Roles',
                'Meses',
                'Parametros',
                'Motivosrechazos',
            ],
            2 => [
                'Solicitudes',
            ],
            3 => [
                'Solicitudes',
                'Motivosrechazos',
                'Formatos',
                'Impresoras',
                'Marcas',
                'Tipoimpresoras',
                'Estados',
                'Vrepcantimpresionesximpresoras',
                'Vrepcantsolxespecilalidades',
                'Vrepcantsolxformatos',
                'Vrepcumplimientosareas',
                'Vrepcumplimientosproyectos',
                'Vrepsolicitudesatrasadas',
                'Vrepsolrechazadas',
                'Vauxcantsolencolaxespecialidades',
            ],
            4 => [
                'Solicitudes',
                'Presupuestos',
                'Proyectos',
                'Areas',
                'Especialidades',
                'Tipousuarios',
                'Clasificaciones',
                'Vrepcantimpresionesximpresoras',
                'Vrepcantsolxespecilalidades',
                'Vrepcantsolxformatos',
                'Vrepcumplimientosareas',
                'Vrepcumplimientosproyectos',
                'Vrepsolicitudesatrasadas',
                'Vrepsolrechazadas',
            ],
        ];

        return in_array($controller, $rolePermissions[$roleId] ?? [], true);
    }

    protected function GetParametros(): string
    {
        $connection = ConnectionManager::get('default');
        $arr = $this->fetchAssoc($connection, 'SELECT desde, hasta FROM parametros');
        if (empty($arr)) {
            return '';
        }

        $paramet = '';
        if (!empty($arr[0]['desde'])) {
            $paramet .= 'Desde: ' . $arr[0]['desde'] . '; ';
        }
        if (!empty($arr[0]['hasta'])) {
            $paramet .= 'Hasta: ' . $arr[0]['hasta'] . '; ';
        }

        return $paramet !== '' ? substr($paramet, 0, -2) : '';
    }

    protected function ObtenerNombreVista($vista = null, $action = null)
    {
        switch ($vista) {
            case 'Periodos':
                return (int)$action === 1 ? 'Periodos' : $vista;
            default:
                return $vista;
        }
    }

    protected function check_in_range($start_date, $end_date, $evaluame): bool
    {
        return $evaluame >= $start_date && $evaluame <= $end_date;
    }

    public function CambiarDeArrayAString($fecha = null): string
    {
        $a = $fecha['year'];
        $m = str_pad((string)$fecha['month'], 2, '0', STR_PAD_LEFT);
        $d = str_pad((string)$fecha['day'], 2, '0', STR_PAD_LEFT);
        return $a . '-' . $m . '-' . $d;
    }

    protected function GetHoyString(): string
    {
        return date('Y-m-d');
    }

    protected function RegistrarTraza($tipo_accion, $tabla = null, $id_objeto = null): void
    {
        $userId = (int)$this->getAuthUser('id');
        if ($userId <= 0) {
            return;
        }

        $connection = ConnectionManager::get('default');
        $connection->execute(
            'INSERT INTO trazas (user_id, accione_id, tabla, fecha, idObjeto, ip)
             VALUES (:user_id, :accione_id, :tabla, :fecha, :id_objeto, :ip)',
            [
                'user_id' => $userId,
                'accione_id' => (int)$tipo_accion,
                'tabla' => (string)$tabla,
                'fecha' => date('Y-m-d H:i:s'),
                'id_objeto' => $id_objeto,
                'ip' => (string)$this->getRequest()->clientIp(),
            ]
        );
    }

    protected function idsxcomas($arr_ids = null, $nombrecampo = ''): string
    {
        if (empty($arr_ids)) {
            return '(0)';
        }

        $ids = [];
        foreach ($arr_ids as $item) {
            if (isset($item[$nombrecampo])) {
                $ids[] = $item[$nombrecampo];
            }
        }

        return empty($ids) ? '(0)' : '(' . implode(',', $ids) . ')';
    }

    protected function enviar_correo($dest, $asunto, $texto, $registrar = true): bool
    {
        $mailer = new Mailer('default');

        try {
            $mailer->setTo($dest)
                ->setSubject($asunto)
                ->send($texto);
        } catch (\Throwable $ex) {
            if ($registrar) {
                $this->RegistrarTraza(7, $this->getName());
                $connection = ConnectionManager::get('default');
                $connection->execute(
                    'INSERT INTO emails_pendientes (para, asunto, texto) VALUES (:para, :asunto, :texto)',
                    ['para' => $dest, 'asunto' => $asunto, 'texto' => $texto]
                );
            }
            return false;
        }

        return true;
    }

    protected function fetchAssoc($connection, string $sql, array $params = []): array
    {
        return $connection->execute($sql, $params)->fetchAll('assoc');
    }

    protected function fetchFirstAssoc($connection, string $sql, array $params = []): ?array
    {
        $rows = $this->fetchAssoc($connection, $sql, $params);

        return $rows[0] ?? null;
    }

    protected function resolvePageTitle(): string
    {
        $controller = (string)$this->getRequest()->getParam('controller');
        $action = (string)$this->getRequest()->getParam('action');

        $titles = [
            'Menus' => 'Panel principal',
            'Users' => $action === 'login' ? 'Acceso seguro' : 'Gestion de usuarios',
            'Solicitudes' => 'Solicitudes',
            'Presupuestos' => 'Control presupuestario',
            'Proyectos' => 'Gestion de proyectos',
            'Areas' => 'Areas',
            'Especialidades' => 'Especialidades',
            'Clasificaciones' => 'Clasificaciones',
            'Formatos' => 'Formatos',
            'Impresoras' => 'Impresoras',
            'Marcas' => 'Marcas',
            'Tipoimpresoras' => 'Tipos de impresoras',
            'Tipousuarios' => 'Tipos de usuario',
            'Estados' => 'Estados',
            'Parametros' => 'Parametros',
            'Roles' => 'Roles',
            'Backups' => 'Respaldos',
            'Trazas' => 'Trazas',
            'Vrepcantimpresionesximpresoras' => 'Reporte por impresoras',
            'Vrepcantsolxespecilalidades' => 'Reporte por especialidades',
            'Vrepcantsolxformatos' => 'Reporte por formatos',
            'Vrepcumplimientosareas' => 'Cumplimiento por areas',
            'Vrepcumplimientosproyectos' => 'Cumplimiento por proyectos',
            'Vrepsolicitudesatrasadas' => 'Solicitudes atrasadas',
            'Vrepsolrechazadas' => 'Solicitudes rechazadas',
            'Vauxcantsolencolaxespecialidades' => 'Cola por especialidades',
        ];

        return $titles[$controller] ?? ucfirst($controller);
    }
}
