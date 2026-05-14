<?php
declare(strict_types=1);

namespace App\View;

use Cake\Datasource\ConnectionManager;
use Cake\Routing\Router;
use Cake\View\View;

class AppView extends View
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadHelper('Html', ['className' => 'App.SimcenHtml']);
        $this->loadHelper('Form', ['className' => 'App.SimcenForm']);
    }

    public function FF($fecha = null): string
    {
        return $fecha !== null ? $fecha->i18nFormat('yyyy-MM-dd') : '';
    }

    public function FFParam($fecha = null): string
    {
        if ($fecha === null) {
            return '';
        }

        try {
            return $fecha->i18nFormat('yyyy/MM/dd');
        } catch (\Throwable $e) {
            return (string)$fecha;
        }
    }

    public function FFH($fecha = null): string
    {
        return $fecha !== null ? $fecha->i18nFormat('yyyy-MM-dd HH:mm') : '';
    }

    public function getNotif(): array
    {
        $result = [];
        $connection = ConnectionManager::get('default');
        $session = $this->getRequest()->getSession();

        if ($session->read('Auth.User.role_id') == '3') {
            $pending = $connection->execute('SELECT id FROM vrepsolicitudesatrasadas')->fetchAll('assoc');
            if (count($pending) > 0) {
                $result[] = [
                    'vinculo' => $this->normalizeLegacyPath('/simcen/vrepsolicitudesatrasadas'),
                    'titulo' => 'Tiene ' . count($pending) . ' solicitudes atrasadas',
                ];
            }
        }

        if ($session->read('Auth.User.role_id') == '2') {
            $rows = $connection->execute(
                'SELECT index_cambio FROM users WHERE id = :id',
                ['id' => (int)$session->read('Auth.User.id')]
            )->fetchAll('assoc');

            $row = $rows[0] ?? null;

            if ($row && (int)$row['index_cambio'] === 0) {
                $result[] = [
                    'vinculo' => $this->normalizeLegacyPath('/simcen/solicitudes'),
                    'titulo' => 'Han ocurrido cambios de estado en sus solicitudes',
                ];
            }
        }

        return $result;
    }

    public function normalizeLegacyPath(string $path): string
    {
        if (strpos($path, '/simcen/') !== 0) {
            return $path;
        }

        $base = rtrim(Router::url('/', true), '/');

        return $base . '/' . ltrim(substr($path, strlen('/simcen/')), '/');
    }

    public function normalizeLegacyHtml(string $html): string
    {
        $base = rtrim($this->Url->build('/'), '/');
        $patterns = [
            'href="/simcen/' => 'href="' . $base . '/',
            "href='/simcen/" => "href='" . $base . '/',
            'action="/simcen/' => 'action="' . $base . '/',
            "action='/simcen/" => "action='" . $base . '/',
            'src="/simcen/' => 'src="' . $base . '/',
            "src='/simcen/" => "src='" . $base . '/',
        ];

        return strtr($html, $patterns);
    }
}
