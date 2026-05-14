<?php
declare(strict_types=1);

namespace App\View\Helper;

trait ActionIconTrait
{
    protected function getActionIconMeta($title): array
    {
        if (!is_scalar($title)) {
            return [null, null];
        }

        $raw = trim(strip_tags((string)$title));
        if ($raw === '') {
            return [null, null];
        }

        $normalized = strtolower($raw);
        $map = [
            'view' => ['fa fa-eye', 'Ver'],
            'ver' => ['fa fa-eye', 'Ver'],
            'open' => ['fa fa-folder-open', 'Abrir'],
            'abrir' => ['fa fa-folder-open', 'Abrir'],
            'details' => ['fa fa-eye', 'Ver detalles'],
            'detalle' => ['fa fa-eye', 'Ver detalles'],
            'detalles' => ['fa fa-eye', 'Ver detalles'],
            'edit' => ['fa fa-pencil', 'Editar'],
            'editar' => ['fa fa-pencil', 'Editar'],
            'modify' => ['fa fa-pencil', 'Modificar'],
            'modificar' => ['fa fa-pencil', 'Modificar'],
            'delete' => ['fa fa-trash', 'Eliminar'],
            'eliminar' => ['fa fa-trash', 'Eliminar'],
            'borrar' => ['fa fa-trash', 'Eliminar'],
            'reset' => ['fa fa-refresh', 'Resetear'],
            'resetear' => ['fa fa-refresh', 'Resetear'],
            'reiniciar' => ['fa fa-refresh', 'Resetear'],
            'imprimir' => ['fa fa-print', 'Imprimir'],
            'rechazar' => ['fa fa-ban', 'Rechazar'],
            'activar' => ['fa fa-toggle-on', 'Activar'],
            'desactivar' => ['fa fa-toggle-off', 'Desactivar'],
            'salvar' => ['fa fa-save', 'Salvar'],
            'restaurar' => ['fa fa-undo', 'Restaurar'],
        ];

        return $map[$normalized] ?? [null, null];
    }
}
