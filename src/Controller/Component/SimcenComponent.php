<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Datasource\ConnectionManager;
use Cake\Routing\Router;
use Psr\Http\Message\UploadedFileInterface;

class SimcenComponent extends Component
{
    protected $connection;

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->connection = ConnectionManager::get('default');
    }

    public function getSystemContext($user, $request = null): array
    {
        return [
            'roleLabel' => $this->getRoleLabel($user),
            'navigation' => $this->buildNavigation($user),
            'notifications' => $this->getNotifications($user),
            'quickActions' => $this->getQuickActions($user),
            'pulseUrl' => Router::url(['controller' => 'Menus', 'action' => 'pulse', '_ext' => 'json']),
            'currentPath' => $request ? $request->getRequestTarget() : '',
        ];
    }

    public function getDashboard($user): array
    {
        $roleId = $user ? (int)$user['role_id'] : 0;

        return [
            'hero' => $this->getDashboardHero($user),
            'cards' => $this->getDashboardCards($user),
            'queue' => $roleId === 3 ? $this->getQueueDigest($user) : [],
            'budgets' => $roleId === 4 ? $this->getBudgetOverview($user) : [],
            'reports' => $roleId === 3 ? $this->getReportSummary() : ['byFormat' => [], 'byPrinter' => []],
            'repository' => in_array($roleId, [2, 4], true) ? $this->getRepositoryHighlights($user) : [],
            'bridge' => $this->getRoleBlueprint($user),
        ];
    }

    public function getNotifications($user): array
    {
        if (!$user) {
            return [];
        }

        $notifications = [];
        $roleId = (int)$user['role_id'];

        if ($roleId === 3) {
            $queue = $this->fetchOne('SELECT COUNT(*) AS total FROM solicitudes WHERE estado_id = 1');
            if ((int)$queue['total'] > 0) {
                $notifications[] = [
                    'title' => 'Cola operativa activa',
                    'message' => $queue['total'] . ' solicitudes esperan control y salida a impresion.',
                    'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'index', 1]),
                    'variant' => 'warning',
                ];
            }
        }

        if (in_array($roleId, [2, 4], true) && !empty($user['id'])) {
            $changes = $this->fetchOne('SELECT index_cambio FROM users WHERE id = :id', ['id' => (int)$user['id']]);
            if ($changes && (int)$changes['index_cambio'] === 0) {
                $notifications[] = [
                    'title' => 'Estado actualizado',
                    'message' => 'Hay solicitudes impresas o rechazadas que requieren revision.',
                    'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'index', 1]),
                    'variant' => 'success',
                ];
            }
        }

        if ($roleId === 1) {
            $pendingEmails = $this->getPendingEmailsCount();
            if ($pendingEmails > 0) {
                $notifications[] = [
                    'title' => 'Alertas de seguridad',
                    'message' => $pendingEmails . ' correos quedaron pendientes de envio.',
                    'url' => Router::url(['controller' => 'Backups', 'action' => 'restore']),
                    'variant' => 'warning',
                ];
            }
        }

        return $notifications;
    }

    public function getAllowedClassificationIds($user): array
    {
        if (!$user) {
            return [1];
        }

        $rows = $this->fetchAll(
            'SELECT clasificacione_id
             FROM clasificaciones_tipousuarios
             WHERE tipousuario_id = :tipousuario_id
             ORDER BY clasificacione_id',
            ['tipousuario_id' => (int)$user['tipousuario_id']]
        );

        if (empty($rows)) {
            return [1];
        }

        $ids = [];
        foreach ($rows as $row) {
            $ids[] = (int)$row['clasificacione_id'];
        }

        return $ids;
    }

    public function getAllowedClassificationsList($user): array
    {
        $ids = $this->getAllowedClassificationIds($user);

        if (empty($ids)) {
            return [];
        }

        return $this->fetchList(
            'SELECT id, nombre FROM clasificaciones WHERE id IN (' . implode(',', $ids) . ') ORDER BY id'
        );
    }

    public function getProjectOptionsForArea($areaId): array
    {
        return $this->fetchList(
            'SELECT proyectos.id, proyectos.nombre
             FROM proyectos
             INNER JOIN presupuestos ON presupuestos.proyecto_id = proyectos.id
             WHERE presupuestos.area_id = :area_id AND presupuestos.mese_id = MONTH(CURDATE())
             GROUP BY proyectos.id, proyectos.nombre
             ORDER BY proyectos.nombre',
            ['area_id' => (int)$areaId]
        );
    }

    public function getPrinterOptionsForFormat($formatoId): array
    {
        return $this->fetchList(
            'SELECT impresoras.id, impresoras.nombre_impresora
             FROM impresoras
             INNER JOIN formatos_impresoras ON formatos_impresoras.impresora_id = impresoras.id
             WHERE formatos_impresoras.formato_id = :formato_id
               AND impresoras.funcionamiento = 1
             ORDER BY impresoras.nombre_impresora',
            ['formato_id' => (int)$formatoId]
        );
    }

    public function calculateRequestCost($formatoId, $paginas, $copias): float
    {
        $format = $this->fetchOne(
            'SELECT costo_unitario_hoja FROM formatos WHERE id = :id',
            ['id' => (int)$formatoId]
        );

        if (!$format) {
            return 0;
        }

        return (float)$format['costo_unitario_hoja'] * max(1, (int)$paginas) * max(1, (int)$copias);
    }

    public function getBudgetStatus($areaId, $projectId, $requestCost): array
    {
        $assigned = $this->fetchOne(
            'SELECT valor
             FROM presupuestos
             WHERE area_id = :area_id
               AND proyecto_id = :proyecto_id
               AND mese_id = MONTH(CURDATE())',
            [
                'area_id' => (int)$areaId,
                'proyecto_id' => (int)$projectId,
            ]
        );

        $consumed = $this->fetchOne(
            'SELECT IFNULL(SUM(f.costo_unitario_hoja * s.cantidad_copias * IFNULL(s.cantidad_paginas, 1)), 0) AS total
             FROM solicitudes s
             INNER JOIN users u ON u.id = s.user_id
             INNER JOIN formatos f ON f.id = s.formato_id
             WHERE u.area_id = :area_id
               AND s.proyecto_id = :proyecto_id
               AND s.estado_id IN (1, 2)
               AND MONTH(s.fecha_envio) = MONTH(CURDATE())
               AND YEAR(s.fecha_envio) = YEAR(CURDATE())',
            [
                'area_id' => (int)$areaId,
                'proyecto_id' => (int)$projectId,
            ]
        );

        $assignedValue = $assigned ? (float)$assigned['valor'] : 0;
        $consumedValue = $consumed ? (float)$consumed['total'] : 0;
        $available = $assignedValue - $consumedValue;

        return [
            'assigned' => $assignedValue,
            'consumed' => $consumedValue,
            'available' => $available,
            'request' => (float)$requestCost,
            'approved' => $available >= (float)$requestCost && $assignedValue > 0,
        ];
    }

    public function getOrCreateRejectionReason($name): int
    {
        $existing = $this->fetchOne(
            'SELECT id FROM motivosrechazos WHERE nombre = :nombre LIMIT 1',
            ['nombre' => $name]
        );

        if ($existing) {
            return (int)$existing['id'];
        }

        $this->connection->execute(
            'INSERT INTO motivosrechazos (nombre) VALUES (:nombre)',
            ['nombre' => $name]
        );

        return (int)$this->connection->lastInsertId();
    }

    public function hasUploadedDocument($file): bool
    {
        if ($file instanceof UploadedFileInterface) {
            return $file->getError() === UPLOAD_ERR_OK && (string)$file->getClientFilename() !== '';
        }

        return is_array($file) && !empty($file['name']) && isset($file['error']) && (int)$file['error'] === UPLOAD_ERR_OK;
    }

    public function storeUploadedDocument($file, $projectId, $classificationId, $userId)
    {
        if (!$this->hasUploadedDocument($file)) {
            return false;
        }

        $originalName = $file instanceof UploadedFileInterface ? (string)$file->getClientFilename() : (string)$file['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $baseName = pathinfo($originalName, PATHINFO_FILENAME);
        $sanitized = preg_replace('/[^A-Za-z0-9_-]+/', '_', $baseName);
        $code = sprintf(
            'SIMCEN-%s-U%03d-P%03d-C%02d-%s',
            date('YmdHis'),
            (int)$userId,
            (int)$projectId,
            (int)$classificationId,
            substr(sha1($originalName . microtime(true)), 0, 8)
        );
        $generatedName = $code . '-' . substr((string)$sanitized, 0, 40) . ($extension ? '.' . $extension : '');
        $targetDir = WWW_ROOT . 'files';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $target = WWW_ROOT . 'files' . DS . $generatedName;

        if ($file instanceof UploadedFileInterface) {
            try {
                $file->moveTo($target);
            } catch (\Throwable $exception) {
                return false;
            }
        } else {
            if (!move_uploaded_file((string)$file['tmp_name'], $target)) {
                return false;
            }
        }

        return [
            'path' => 'files/' . $generatedName,
            'code' => $code,
            'originalName' => $originalName,
        ];
    }

    public function flagUserNotifications($userId): void
    {
        $this->connection->execute(
            'UPDATE users SET index_cambio = 0 WHERE id = :id',
            ['id' => (int)$userId]
        );
    }

    public function markNotificationsRead($userId): void
    {
        $this->connection->execute(
            'UPDATE users SET index_cambio = 1 WHERE id = :id',
            ['id' => (int)$userId]
        );
    }

    protected function getDashboardCards($user): array
    {
        if (!$user) {
            return [];
        }

        $roleId = (int)$user['role_id'];

        if ($roleId === 1) {
            return $this->getAdministratorCards();
        }

        if ($roleId === 2) {
            return $this->getExecutorCards($user);
        }

        if ($roleId === 4) {
            return $this->getDirectorCards($user);
        }

        $queue = $this->fetchOne('SELECT COUNT(*) AS total FROM solicitudes WHERE estado_id = 1');
        $printed = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM solicitudes
             WHERE estado_id = 2
               AND MONTH(fecha_decision) = MONTH(CURDATE())
               AND YEAR(fecha_decision) = YEAR(CURDATE())'
        );
        $rejected = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM solicitudes
             WHERE estado_id = 3
               AND MONTH(fecha_decision) = MONTH(CURDATE())
               AND YEAR(fecha_decision) = YEAR(CURDATE())'
        );
        $activePrinters = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM impresoras WHERE funcionamiento = 1'
        );

        return [
            ['label' => 'Solicitudes en cola', 'value' => (int)$queue['total'], 'tone' => 'queue'],
            ['label' => 'Impresiones del mes', 'value' => (int)$printed['total'], 'tone' => 'success'],
            ['label' => 'Rechazos del mes', 'value' => (int)$rejected['total'], 'tone' => 'danger'],
            ['label' => 'Impresoras activas', 'value' => (int)$activePrinters['total'], 'tone' => 'budget'],
        ];
    }

    protected function getAdministratorCards(): array
    {
        $users = $this->fetchOne('SELECT COUNT(*) AS total FROM users');
        $traces = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM trazas
             WHERE DATE(fecha) = CURDATE()'
        );
        $pendingEmails = $this->getPendingEmailsCount();
        $backups = glob(ROOT . DS . 'salva' . DS . '*.sql') ?: [];

        return [
            ['label' => 'Usuarios registrados', 'value' => (int)$users['total'], 'tone' => 'queue'],
            ['label' => 'Trazas de hoy', 'value' => (int)$traces['total'], 'tone' => 'success'],
            ['label' => 'Correos pendientes', 'value' => $pendingEmails, 'tone' => 'danger'],
            ['label' => 'Salvas disponibles', 'value' => count($backups), 'tone' => 'budget'],
        ];
    }

    protected function getPendingEmailsCount(): int
    {
        try {
            $row = $this->fetchOne('SELECT COUNT(*) AS total FROM emails_pendientes');
            return $row ? (int)$row['total'] : 0;
        } catch (\Throwable $exception) {
            return 0;
        }
    }

    protected function getExecutorCards($user): array
    {
        $params = ['user_id' => (int)$user['id']];
        $pending = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM solicitudes
             WHERE user_id = :user_id AND estado_id = 1',
            $params
        );
        $printed = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM solicitudes
             WHERE user_id = :user_id AND estado_id = 2',
            $params
        );
        $rejected = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM solicitudes
             WHERE user_id = :user_id AND estado_id = 3',
            $params
        );

        return [
            ['label' => 'Mis solicitudes en cola', 'value' => (int)$pending['total'], 'tone' => 'queue'],
            ['label' => 'Mis documentos impresos', 'value' => (int)$printed['total'], 'tone' => 'success'],
            ['label' => 'Mis solicitudes rechazadas', 'value' => (int)$rejected['total'], 'tone' => 'danger'],
        ];
    }

    protected function getDirectorCards($user): array
    {
        $params = ['area_id' => (int)$user['area_id']];
        $projects = $this->fetchOne(
            'SELECT COUNT(DISTINCT proyecto_id) AS total
             FROM presupuestos
             WHERE area_id = :area_id AND mese_id = MONTH(CURDATE())',
            $params
        );
        $budget = $this->fetchOne(
            'SELECT
                IFNULL(SUM(p.valor), 0) AS asignado,
                IFNULL((
                    SELECT SUM(f.costo_unitario_hoja * s.cantidad_copias * IFNULL(s.cantidad_paginas, 1))
                    FROM solicitudes s
                    INNER JOIN users u ON u.id = s.user_id
                    INNER JOIN formatos f ON f.id = s.formato_id
                    WHERE u.area_id = :area_id
                      AND s.estado_id IN (1, 2)
                      AND MONTH(s.fecha_envio) = MONTH(CURDATE())
                      AND YEAR(s.fecha_envio) = YEAR(CURDATE())
                ), 0) AS consumo
             FROM presupuestos p
             WHERE p.area_id = :area_id
               AND p.mese_id = MONTH(CURDATE())',
            $params
        );
        $requests = $this->fetchOne(
            'SELECT COUNT(*) AS total
             FROM solicitudes s
             INNER JOIN users u ON u.id = s.user_id
             WHERE u.area_id = :area_id
               AND MONTH(s.fecha_envio) = MONTH(CURDATE())
               AND YEAR(s.fecha_envio) = YEAR(CURDATE())',
            $params
        );

        return [
            ['label' => 'Proyectos con presupuesto', 'value' => (int)$projects['total'], 'tone' => 'queue'],
            ['label' => 'Presupuesto asignado', 'value' => '$' . number_format((float)$budget['asignado'], 2), 'tone' => 'success'],
            ['label' => 'Disponible en el area', 'value' => '$' . number_format(((float)$budget['asignado'] - (float)$budget['consumo']), 2), 'tone' => 'budget'],
            ['label' => 'Solicitudes del mes', 'value' => (int)$requests['total'], 'tone' => 'danger'],
        ];
    }

    protected function getQueueDigest($user): array
    {
        $conditions = 'WHERE s.estado_id = 1';
        $params = [];

        if ($user && in_array((int)$user['role_id'], [2, 4], true)) {
            $conditions .= ' AND s.user_id = :user_id';
            $params['user_id'] = (int)$user['id'];
        }

        return $this->fetchAll(
            'SELECT s.id, s.fecha_envio, s.nombre_fichero, s.cantidad_copias, s.cantidad_paginas,
                    u.nombre AS usuario, p.nombre AS proyecto, c.nombre AS clasificacion,
                    f.nombre_formato AS formato
             FROM solicitudes s
             INNER JOIN users u ON u.id = s.user_id
             LEFT JOIN proyectos p ON p.id = s.proyecto_id
             LEFT JOIN clasificaciones c ON c.id = s.clasificacione_id
             LEFT JOIN formatos f ON f.id = s.formato_id
             ' . $conditions . '
             ORDER BY s.fecha_envio ASC, s.id DESC
             LIMIT 8',
            $params
        );
    }

    protected function getBudgetOverview($user): array
    {
        $params = [];
        $where = '';

        if ($user && !empty($user['area_id'])) {
            $where = 'WHERE p.area_id = :area_id';
            $params['area_id'] = (int)$user['area_id'];
        }

        return $this->fetchAll(
            'SELECT a.nombre_area AS area, pr.nombre AS proyecto, p.valor AS asignado,
                    IFNULL(consumo.total, 0) AS consumido,
                    (p.valor - IFNULL(consumo.total, 0)) AS disponible
             FROM presupuestos p
             INNER JOIN areas a ON a.id = p.area_id
             INNER JOIN proyectos pr ON pr.id = p.proyecto_id
             LEFT JOIN (
                SELECT u.area_id, s.proyecto_id,
                       SUM(f.costo_unitario_hoja * s.cantidad_copias * IFNULL(s.cantidad_paginas, 1)) AS total
                FROM solicitudes s
                INNER JOIN users u ON u.id = s.user_id
                INNER JOIN formatos f ON f.id = s.formato_id
                WHERE s.estado_id IN (1, 2)
                  AND MONTH(s.fecha_envio) = MONTH(CURDATE())
                  AND YEAR(s.fecha_envio) = YEAR(CURDATE())
                GROUP BY u.area_id, s.proyecto_id
             ) consumo ON consumo.area_id = p.area_id AND consumo.proyecto_id = p.proyecto_id
             ' . $where . '
             AND p.mese_id = MONTH(CURDATE())
             ORDER BY disponible ASC, area ASC, proyecto ASC
             LIMIT 6',
            $params
        );
    }

    protected function getReportSummary(): array
    {
        return [
            'byFormat' => $this->fetchAll(
                'SELECT f.nombre_formato AS etiqueta, COUNT(s.id) AS total
                 FROM solicitudes s
                 INNER JOIN formatos f ON f.id = s.formato_id
                 GROUP BY f.id, f.nombre_formato
                 ORDER BY total DESC
                 LIMIT 5'
            ),
            'byPrinter' => $this->fetchAll(
                'SELECT i.nombre_impresora AS etiqueta, COUNT(s.id) AS total
                 FROM solicitudes s
                 INNER JOIN impresoras i ON i.id = s.impresora_id
                 WHERE s.estado_id = 2
                 GROUP BY i.id, i.nombre_impresora
                 ORDER BY total DESC
                 LIMIT 5'
            ),
        ];
    }

    protected function getRepositoryHighlights($user): array
    {
        $ids = $this->getAllowedClassificationIds($user);

        return $this->fetchAll(
            'SELECT s.id, p.nombre AS proyecto, s.nombre_fichero, c.nombre AS clasificacion, s.fecha_decision
             FROM solicitudes s
             LEFT JOIN proyectos p ON p.id = s.proyecto_id
             LEFT JOIN clasificaciones c ON c.id = s.clasificacione_id
             WHERE s.estado_id = 2
               AND s.clasificacione_id IN (' . implode(',', $ids) . ')
             ORDER BY s.fecha_decision DESC, s.id DESC
             LIMIT 6'
        );
    }

    protected function getRoleBlueprint($user): array
    {
        $roleId = $user ? (int)$user['role_id'] : 0;

        if ($roleId === 1) {
            return [
                'name' => 'Centro de seguridad',
                'summary' => 'Panel exclusivo para control de usuarios, trazabilidad, respaldo y mantenimiento de la plataforma.',
                'steps' => [
                    'Revise trazas y eventos relevantes del dia.',
                    'Ejecute salvas, restauraciones o ajustes de mantenimiento controlado.',
                    'Mantenga usuarios, contrasenas y perfiles operativos sin exponer modulos ajenos a seguridad.',
                ],
                'channels' => [
                    'Usuarios y control de acceso.',
                    'Trazas del sistema.',
                    'Backups, restauracion y parametros.',
                ],
            ];
        }

        if ($roleId === 3) {
            return [
                'name' => 'Centro de produccion',
                'summary' => 'Vista operativa para atender cola de impresion, disponibilidad de impresoras y reportes diarios.',
                'steps' => [
                    'Priorice la cola activa y resuelva bloqueos de impresion.',
                    'Valide impresoras, formatos y configuraciones disponibles.',
                    'Controle salida final y reporte indicadores de produccion.',
                ],
                'channels' => [
                    'Cola de impresion.',
                    'Configuracion de formatos e impresoras.',
                    'Reportes de cumplimiento y volumen.',
                ],
            ];
        }

        if ($roleId === 4) {
            return [
                'name' => 'Gobierno del servicio',
                'summary' => 'El director o jefe controla presupuesto, estructura organizativa y parametros de gestion del servicio.',
                'steps' => [
                    'Asigne o reajuste presupuestos por area y proyecto.',
                    'Mantenga proyectos, areas, especialidades, tipos de usuario y clasificaciones.',
                    'Acompañe las solicitudes de impresion desde su area.',
                ],
                'channels' => [
                    'Presupuestos y proyectos.',
                    'Areas y especialidades.',
                    'Clasificacion documental y tipos de usuario.',
                ],
            ];
        }

        return [
            'name' => 'Espacio personal',
            'summary' => 'El ejecutor registra solicitudes y consulta el repositorio segun su nivel de clasificacion.',
            'steps' => [
                'Registre nuevas solicitudes de impresion.',
                'Siga el estado de sus solicitudes enviadas.',
                'Busque documentos impresos permitidos por su nivel de seguridad.',
            ],
            'channels' => [
                'Solicitudes personales.',
                'Repositorio documental autorizado.',
            ],
        ];
    }

    protected function buildNavigation($user): array
    {
        if (!$user) {
            return [];
        }

        $roleId = (int)$user['role_id'];
        $dashboardItem = ['label' => 'Panel principal', 'icon' => 'fa fa-dashboard', 'url' => Router::url(['controller' => 'Menus', 'action' => 'index'])];

        if ($roleId === 1) {
            return [[
                'section' => 'Seguridad Triple A',
                'items' => [
                    $dashboardItem,
                    ['label' => 'Usuarios', 'icon' => 'fa fa-users', 'url' => Router::url(['controller' => 'Users', 'action' => 'index'])],
                    ['label' => 'Trazas', 'icon' => 'fa fa-shield', 'url' => Router::url(['controller' => 'Trazas', 'action' => 'index'])],
                    ['label' => 'Salvas y restauracion', 'icon' => 'fa fa-database', 'url' => Router::url(['controller' => 'Backups', 'action' => 'restore'])],
                ],
            ]];
        }

        if ($roleId === 2) {
            return [[
                'section' => 'Solicitudes',
                'items' => [
                    $dashboardItem,
                    ['label' => 'Nueva solicitud', 'icon' => 'fa fa-plus-circle', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'add'])],
                    ['label' => 'Mis solicitudes', 'icon' => 'fa fa-folder-open', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'index', 1])],
                    ['label' => 'Mis rechazadas', 'icon' => 'fa fa-times-circle', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'index', 3])],
                    ['label' => 'Repositorio documental', 'icon' => 'fa fa-search', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'busquedas'])],
                ],
            ]];
        }

        if ($roleId === 3) {
            return [
                [
                    'section' => 'Operacion',
                    'items' => [
                        $dashboardItem,
                        ['label' => 'Cola de impresion', 'icon' => 'fa fa-tasks', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'index', 1])],
                        ['label' => 'Impresas', 'icon' => 'fa fa-print', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'index', 2])],
                        ['label' => 'Rechazadas', 'icon' => 'fa fa-ban', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'index', 3])],
                        ['label' => 'Formatos', 'icon' => 'fa fa-file-text-o', 'url' => Router::url(['controller' => 'Formatos', 'action' => 'index'])],
                        ['label' => 'Impresoras', 'icon' => 'fa fa-print', 'url' => Router::url(['controller' => 'Impresoras', 'action' => 'index'])],
                        ['label' => 'Marcas', 'icon' => 'fa fa-tag', 'url' => Router::url(['controller' => 'Marcas', 'action' => 'index'])],
                        ['label' => 'Tipos de impresora', 'icon' => 'fa fa-cogs', 'url' => Router::url(['controller' => 'Tipoimpresoras', 'action' => 'index'])],
                        ['label' => 'Checklist de calidad', 'icon' => 'fa fa-check-square-o', 'url' => Router::url(['controller' => 'Motivosrechazos', 'action' => 'index'])],
                    ],
                ],
                [
                    'section' => 'Reportes',
                    'items' => [
                        ['label' => 'Solicitudes por formato', 'icon' => 'fa fa-bar-chart', 'url' => Router::url(['controller' => 'Vrepcantsolxformatos', 'action' => 'index'])],
                        ['label' => 'Solicitudes por impresora', 'icon' => 'fa fa-print', 'url' => Router::url(['controller' => 'Vrepcantimpresionesximpresoras', 'action' => 'index'])],
                        ['label' => 'Cantidad por clasificacion', 'icon' => 'fa fa-pie-chart', 'url' => Router::url(['controller' => 'Vrepcantsolxespecilalidades', 'action' => 'index'])],
                        ['label' => 'Cumplimiento de areas', 'icon' => 'fa fa-line-chart', 'url' => Router::url(['controller' => 'Vrepcumplimientosareas', 'action' => 'index'])],
                        ['label' => 'Cumplimiento de proyectos', 'icon' => 'fa fa-area-chart', 'url' => Router::url(['controller' => 'Vrepcumplimientosproyectos', 'action' => 'index'])],
                        ['label' => 'Solicitudes rechazadas', 'icon' => 'fa fa-times-circle', 'url' => Router::url(['controller' => 'Vrepsolrechazadas', 'action' => 'index'])],
                        ['label' => 'Solicitudes atrasadas', 'icon' => 'fa fa-clock-o', 'url' => Router::url(['controller' => 'Vrepsolicitudesatrasadas', 'action' => 'index'])],
                    ],
                ],
            ];
        }

        if ($roleId === 4) {
            return [
                [
                    'section' => 'Direccion',
                    'items' => [
                        $dashboardItem,
                        ['label' => 'Presupuestos', 'icon' => 'fa fa-money', 'url' => Router::url(['controller' => 'Presupuestos', 'action' => 'index'])],
                        ['label' => 'Proyectos', 'icon' => 'fa fa-building', 'url' => Router::url(['controller' => 'Proyectos', 'action' => 'index'])],
                        ['label' => 'Areas', 'icon' => 'fa fa-sitemap', 'url' => Router::url(['controller' => 'Areas', 'action' => 'index'])],
                        ['label' => 'Especialidades', 'icon' => 'fa fa-briefcase', 'url' => Router::url(['controller' => 'Especialidades', 'action' => 'index'])],
                        ['label' => 'Tipos de usuario', 'icon' => 'fa fa-id-badge', 'url' => Router::url(['controller' => 'Tipousuarios', 'action' => 'index'])],
                        ['label' => 'Clasificaciones', 'icon' => 'fa fa-lock', 'url' => Router::url(['controller' => 'Clasificaciones', 'action' => 'index'])],
                    ],
                ],
                [
                    'section' => 'Solicitudes',
                    'items' => [
                        ['label' => 'Nueva solicitud', 'icon' => 'fa fa-plus-circle', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'add'])],
                        ['label' => 'Mis solicitudes', 'icon' => 'fa fa-folder-open', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'index', 1])],
                        ['label' => 'Repositorio documental', 'icon' => 'fa fa-search', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'busquedas'])],
                    ],
                ],
                [
                    'section' => 'Reportes',
                    'items' => [
                        ['label' => 'Solicitudes por formato', 'icon' => 'fa fa-bar-chart', 'url' => Router::url(['controller' => 'Vrepcantsolxformatos', 'action' => 'index'])],
                        ['label' => 'Solicitudes por impresora', 'icon' => 'fa fa-print', 'url' => Router::url(['controller' => 'Vrepcantimpresionesximpresoras', 'action' => 'index'])],
                        ['label' => 'Cantidad por clasificacion', 'icon' => 'fa fa-pie-chart', 'url' => Router::url(['controller' => 'Vrepcantsolxespecilalidades', 'action' => 'index'])],
                        ['label' => 'Cumplimiento de areas', 'icon' => 'fa fa-line-chart', 'url' => Router::url(['controller' => 'Vrepcumplimientosareas', 'action' => 'index'])],
                        ['label' => 'Cumplimiento de proyectos', 'icon' => 'fa fa-area-chart', 'url' => Router::url(['controller' => 'Vrepcumplimientosproyectos', 'action' => 'index'])],
                        ['label' => 'Solicitudes rechazadas', 'icon' => 'fa fa-times-circle', 'url' => Router::url(['controller' => 'Vrepsolrechazadas', 'action' => 'index'])],
                        ['label' => 'Solicitudes atrasadas', 'icon' => 'fa fa-clock-o', 'url' => Router::url(['controller' => 'Vrepsolicitudesatrasadas', 'action' => 'index'])],
                    ],
                ],
            ];
        }

        return [];
    }

    protected function getQuickActions($user): array
    {
        if (!$user) {
            return [];
        }

        $actions = [
            ['label' => 'Actualizar contrasena', 'url' => Router::url(['controller' => 'Users', 'action' => 'cambiarmipass'])],
            ['label' => 'Cerrar sesion', 'url' => Router::url(['controller' => 'Users', 'action' => 'logout'])],
        ];

        if (in_array((int)$user['role_id'], [2, 4], true)) {
            array_unshift($actions, ['label' => 'Crear solicitud', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'add'])]);
        }

        return $actions;
    }

    protected function getDashboardHero($user): array
    {
        $roleId = $user ? (int)$user['role_id'] : 0;

        if ($roleId === 1) {
            return [
                'kicker' => 'Seguridad Triple A',
                'title' => 'Administracion segura de usuarios, trazas y base de datos',
                'description' => 'Este espacio concentra solo funciones de seguridad, mantenimiento y respaldo de la plataforma.',
                'actions' => [
                    ['label' => 'Usuarios', 'url' => Router::url(['controller' => 'Users', 'action' => 'index'])],
                    ['label' => 'Trazas', 'url' => Router::url(['controller' => 'Trazas', 'action' => 'index'])],
                ],
            ];
        }

        if ($roleId === 3) {
            return [
                'kicker' => 'Operacion',
                'title' => 'Control de cola de impresion y disponibilidad operativa',
                'description' => 'El operador gestiona solicitudes, formatos, impresoras y reportes de salida.',
                'actions' => [
                    ['label' => 'Ver cola', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'index', 1])],
                    ['label' => 'Ver reportes', 'url' => Router::url(['controller' => 'Vrepcantsolxformatos', 'action' => 'index'])],
                ],
            ];
        }

        if ($roleId === 4) {
            return [
                'kicker' => 'Direccion',
                'title' => 'Gestion de presupuestos, estructura y solicitudes del area',
                'description' => 'El director o jefe administra el gobierno del servicio y acompana la demanda documental de su area.',
                'actions' => [
                    ['label' => 'Presupuestos', 'url' => Router::url(['controller' => 'Presupuestos', 'action' => 'index'])],
                    ['label' => 'Nueva solicitud', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'add'])],
                ],
            ];
        }

        return [
            'kicker' => 'Solicitudes',
            'title' => 'Registro y consulta documental segun nivel de clasificacion',
            'description' => 'El ejecutor crea solicitudes y consulta el repositorio autorizado por su perfil de seguridad.',
            'actions' => [
                ['label' => 'Registrar solicitud', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'add'])],
                ['label' => 'Buscar documentos', 'url' => Router::url(['controller' => 'Solicitudes', 'action' => 'busquedas'])],
            ],
        ];
    }

    protected function getRoleLabel($user): string
    {
        $roles = [
            1 => 'Administrador',
            2 => 'Ejecutor',
            3 => 'Operador',
            4 => 'Director/Jefe',
        ];

        if (!$user) {
            return 'Invitado';
        }

        return $roles[(int)$user['role_id']] ?? 'Usuario';
    }

    protected function fetchOne($sql, $params = []): ?array
    {
        $rows = $this->fetchAll($sql, $params);

        return empty($rows) ? null : $rows[0];
    }

    protected function fetchAll($sql, $params = []): array
    {
        return $this->connection->execute($sql, $params)->fetchAll('assoc');
    }

    protected function fetchList($sql, $params = []): array
    {
        $rows = $this->fetchAll($sql, $params);
        $list = [];

        foreach ($rows as $row) {
            $values = array_values($row);
            $list[$values[0]] = $values[1];
        }

        return $list;
    }
}
