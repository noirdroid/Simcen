<?php
namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;

class SolicitudesController extends AppController
{
    public function getImpXForm()
    {
        $idFormato = (int)$this->request->getData('idFormato');
        $impresoras = $this->Simcen->getPrinterOptionsForFormat($idFormato);
        $this->set(compact('impresoras'));
        $this->set('_serialize', ['impresoras']);
    }

    public function index($estado = 1)
    {
        $estado = (int)$estado;
        $roleId = (int)$this->getAuthUser('role_id');
        $conditions = ['Solicitudes.estado_id' => $estado];

        if (in_array($roleId, [2, 4], true)) {
            $conditions['Solicitudes.user_id'] = (int)$this->getAuthUser('id');
            $this->Simcen->markNotificationsRead($this->getAuthUser('id'));
        }

        $this->paginate = [
            'contain' => ['Users', 'Formatos', 'Estados', 'Proyectos', 'Impresoras', 'Clasificaciones', 'Motivosrechazos'],
            'conditions' => $conditions,
            'order' => ['Solicitudes.fecha_envio' => 'DESC', 'Solicitudes.id' => 'DESC'],
        ];

        $solicitudes = $this->paginate($this->Solicitudes);
        $labels = [1 => 'en cola', 2 => 'impresas', 3 => 'rechazadas'];
        $tipo = isset($labels[$estado]) ? $labels[$estado] : 'activas';

        $this->set(compact('solicitudes', 'estado', 'tipo'));
    }

    public function busquedas()
    {
        $allowedIds = $this->Simcen->getAllowedClassificationIds($this->getAuthUser());
        $conditions = ['Solicitudes.estado_id' => 2, 'Solicitudes.clasificacione_id IN' => $allowedIds];

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            if (!empty($data['fichero'])) {
                $conditions['Solicitudes.nombre_fichero LIKE'] = '%' . trim($data['fichero']) . '%';
            }
            if (!empty($data['desde'])) {
                $conditions['Solicitudes.fecha_decision >='] = $data['desde'];
            }
            if (!empty($data['hasta'])) {
                $conditions['Solicitudes.fecha_decision <='] = $data['hasta'];
            }
            if (!empty($data['user_id'])) {
                $conditions['Solicitudes.user_id'] = (int)$data['user_id'];
            }
            if (!empty($data['proyecto_id'])) {
                $conditions['Solicitudes.proyecto_id'] = (int)$data['proyecto_id'];
            }
            if (!empty($data['clasificacione_id'])) {
                $conditions['Solicitudes.clasificacione_id'] = (int)$data['clasificacione_id'];
            }
        }

        $this->paginate = [
            'contain' => ['Users', 'Formatos', 'Proyectos', 'Clasificaciones', 'Impresoras'],
            'conditions' => $conditions,
            'order' => ['Solicitudes.fecha_decision' => 'DESC', 'Solicitudes.id' => 'DESC'],
        ];

        $solicitudes = $this->paginate($this->Solicitudes);
        $users = $this->Solicitudes->Users->find('list', ['order' => ['Users.nombre' => 'ASC']]);
        $proyectos = $this->Solicitudes->Proyectos->find('list', ['order' => ['Proyectos.nombre' => 'ASC']]);
        $clasificaciones = $this->Simcen->getAllowedClassificationsList($this->getAuthUser());
        $this->set(compact('solicitudes', 'users', 'proyectos', 'clasificaciones'));
    }

    public function view($id = null)
    {
        $solicitude = $this->Solicitudes->get($id, [
            'contain' => ['Users', 'Formatos', 'Estados', 'Proyectos', 'Impresoras', 'Clasificaciones', 'Motivosrechazos'],
        ]);

        $this->assertAccessToRequest($solicitude);
        $this->set(compact('solicitude'));
    }

    public function add()
    {
        $solicitude = $this->Solicitudes->newEmptyEntity();
        $user = $this->getAuthUser();

        if ($this->request->is('post')) {
            $data = (array)$this->request->getData();
            $uploadedFile = $data['nombre_fichero'] ?? null;
            unset($data['nombre_fichero']);
            $solicitude = $this->Solicitudes->patchEntity($solicitude, $data);
            $solicitude->user_id = (int)$user['id'];
            $solicitude->fecha_envio = date('Y-m-d');
            $solicitude->estado_id = 1;

            $upload = $this->Simcen->storeUploadedDocument(
                $uploadedFile,
                $solicitude->proyecto_id,
                $solicitude->clasificacione_id,
                $solicitude->user_id
            );

            if (!$upload) {
                $this->Flash->error(__('El documento no pudo subirse de forma segura. Revise formato, tamaño y permisos.'));
            } else {
                $solicitude->nombre_fichero = $upload['path'];
                $solicitude->cantidad_paginas = max(1, (int)$solicitude->cantidad_paginas);
                $solicitude->cantidad_copias = max(1, (int)$solicitude->cantidad_copias);

                $requestCost = $this->Simcen->calculateRequestCost(
                    $solicitude->formato_id,
                    $solicitude->cantidad_paginas,
                    $solicitude->cantidad_copias
                );
                $budget = $this->Simcen->getBudgetStatus($user['area_id'], $solicitude->proyecto_id, $requestCost);

                if (!$budget['approved']) {
                    $solicitude->estado_id = 3;
                    $solicitude->fecha_decision = date('Y-m-d');
                    $solicitude->motivosrechazo_id = $this->Simcen->getOrCreateRejectionReason('Presupuesto mensual excedido');
                }

                if ($this->Solicitudes->save($solicitude)) {
                    if ((int)$solicitude->estado_id === 3) {
                        $this->RegistrarTraza(4, 'Solicitudes', $solicitude->id);
                        $this->Flash->error(__('La solicitud fue rechazada automáticamente. Disponible: $' . number_format($budget['available'], 2) . ' | Solicitud: $' . number_format($budget['request'], 2)));
                    } else {
                        $this->RegistrarTraza(1, 'Solicitudes', $solicitude->id);
                        $this->Flash->success(__('La solicitud fue registrada con éxito y quedó en cola para control de calidad.'));
                    }

                    return $this->redirect(['action' => 'index', $solicitude->estado_id]);
                }

                $this->Flash->error(__('No fue posible registrar la solicitud.'));
            }
        }

        $formatos = $this->Solicitudes->Formatos->find('list', ['order' => ['Formatos.nombre_formato' => 'ASC']]);
        $proyectos = $this->Simcen->getProjectOptionsForArea($user['area_id']);
        $clasificaciones = $this->Simcen->getAllowedClassificationsList($user);
        $this->set(compact('solicitude', 'formatos', 'proyectos', 'clasificaciones'));
    }

    public function edit($id = null)
    {
        $solicitude = $this->Solicitudes->get($id);
        $this->assertOwnerPendingRequest($solicitude);
        $user = $this->getAuthUser();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = (array)$this->request->getData();
            $uploadedFile = $data['nombre_fichero'] ?? null;
            unset($data['nombre_fichero']);
            $solicitude = $this->Solicitudes->patchEntity($solicitude, $data);

            if ($this->Simcen->hasUploadedDocument($uploadedFile)) {
                $upload = $this->Simcen->storeUploadedDocument(
                    $uploadedFile,
                    $solicitude->proyecto_id,
                    $solicitude->clasificacione_id,
                    $solicitude->user_id
                );
                if (!$upload) {
                    $this->Flash->error(__('No fue posible reemplazar el documento.'));
                } else {
                    $solicitude->nombre_fichero = $upload['path'];
                }
            }

            $requestCost = $this->Simcen->calculateRequestCost(
                $solicitude->formato_id,
                $solicitude->cantidad_paginas,
                $solicitude->cantidad_copias
            );
            $budget = $this->Simcen->getBudgetStatus($user['area_id'], $solicitude->proyecto_id, $requestCost);

            if (!$budget['approved']) {
                $this->Flash->error(__('La modificación excede el presupuesto mensual disponible.'));
            } elseif ($this->Solicitudes->save($solicitude)) {
                $this->RegistrarTraza(2, 'Solicitudes', $solicitude->id);
                $this->Flash->success(__('La solicitud fue actualizada.'));
                return $this->redirect(['action' => 'index', 1]);
            } else {
                $this->Flash->error(__('No fue posible actualizar la solicitud.'));
            }
        }

        $formatos = $this->Solicitudes->Formatos->find('list', ['order' => ['Formatos.nombre_formato' => 'ASC']]);
        $proyectos = $this->Simcen->getProjectOptionsForArea($user['area_id']);
        $clasificaciones = $this->Simcen->getAllowedClassificationsList($user);
        $this->set(compact('solicitude', 'formatos', 'proyectos', 'clasificaciones'));
        $this->render('add');
    }

    public function imprimir($id = null)
    {
        $solicitude = $this->Solicitudes->get($id, ['contain' => ['Users', 'Formatos', 'Proyectos', 'Clasificaciones']]);
        $printerOptions = $this->Simcen->getPrinterOptionsForFormat($solicitude->formato_id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            if (empty($printerOptions[(int)$data['impresora_id']])) {
                $this->Flash->error(__('Seleccione una impresora activa compatible con el formato solicitado.'));
            } else {
                $solicitude->impresora_id = (int)$data['impresora_id'];
                $solicitude->estado_id = 2;
                $solicitude->fecha_decision = date('Y-m-d');

                if ($this->Solicitudes->save($solicitude)) {
                    $this->RegistrarTraza(5, 'Solicitudes', $solicitude->id);
                    $this->Simcen->flagUserNotifications($solicitude->user_id);
                    $this->Flash->success(__('La solicitud fue liberada a impresión y el usuario quedó notificado.'));

                    return $this->redirect(['action' => 'index', 1]);
                }

                $this->Flash->error(__('No fue posible confirmar la impresión.'));
            }
        }

        $this->set(compact('solicitude', 'printerOptions'));
    }

    public function abrir($id = null)
    {
        $solicitude = $this->Solicitudes->get($id, [
            'contain' => ['Users', 'Formatos', 'Estados', 'Proyectos', 'Impresoras', 'Clasificaciones', 'Motivosrechazos'],
        ]);
        $this->assertAccessToRequest($solicitude);

        $relativePath = ltrim((string)$solicitude->nombre_fichero, '/\\');
        $absolutePath = WWW_ROOT . str_replace(['/', '\\'], DS, $relativePath);
        if (!is_file($absolutePath)) {
            throw new NotFoundException('El documento asociado no se encuentra disponible.');
        }

        return $this->response->withFile($absolutePath, [
            'name' => basename($absolutePath),
            'download' => false,
        ]);
    }

    public function cancelar($id = null)
    {
        $solicitude = $this->Solicitudes->get($id, ['contain' => ['Users', 'Formatos', 'Proyectos', 'Clasificaciones']]);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $solicitude->estado_id = 3;
            $solicitude->fecha_decision = date('Y-m-d');
            $solicitude = $this->Solicitudes->patchEntity($solicitude, $this->request->getData(), ['fields' => ['motivosrechazo_id']]);

            if (empty($solicitude->motivosrechazo_id)) {
                $this->Flash->error(__('Debe indicar un motivo de rechazo.'));
            } elseif ($this->Solicitudes->save($solicitude)) {
                $this->RegistrarTraza(4, 'Solicitudes', $solicitude->id);
                $this->Simcen->flagUserNotifications($solicitude->user_id);
                $this->Flash->success(__('La solicitud fue rechazada y el solicitante fue alertado.'));
                return $this->redirect(['action' => 'index', 1]);
            } else {
                $this->Flash->error(__('No fue posible registrar el rechazo.'));
            }
        }

        $motivosrechazos = $this->Solicitudes->Motivosrechazos->find('list', ['order' => ['Motivosrechazos.nombre' => 'ASC']]);
        $this->set(compact('solicitude', 'motivosrechazos'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $solicitude = $this->Solicitudes->get($id);
        $this->assertOwnerPendingRequest($solicitude);

        if ($this->Solicitudes->delete($solicitude)) {
            $this->RegistrarTraza(3, 'Solicitudes', $solicitude->id);
            $this->Flash->success(__('La solicitud fue eliminada.'));
        } else {
            $this->Flash->error(__('La solicitud no pudo eliminarse.'));
        }

        return $this->redirect(['action' => 'index', 1]);
    }

    public function repositorio()
    {
        return $this->redirect(['action' => 'busquedas']);
    }

    protected function assertAccessToRequest($solicitude)
    {
        $user = $this->getAuthUser();
        $roleId = (int)$user['role_id'];
        $allowedIds = $this->Simcen->getAllowedClassificationIds($user);

        if (!in_array((int)$solicitude->clasificacione_id, $allowedIds, true)) {
            throw new ForbiddenException('Clasificación documental no autorizada.');
        }

        if (in_array($roleId, [2, 4], true) && (int)$solicitude->user_id !== (int)$user['id'] && (int)$solicitude->estado_id !== 2) {
            throw new ForbiddenException('No puede revisar solicitudes activas de otros usuarios.');
        }
    }

    protected function assertOwnerPendingRequest($solicitude)
    {
        $user = $this->getAuthUser();
        if ((int)$solicitude->estado_id !== 1) {
            throw new ForbiddenException('Solo se pueden modificar solicitudes en cola.');
        }

        if ((int)$user['role_id'] !== 1 && (int)$solicitude->user_id !== (int)$user['id']) {
            throw new ForbiddenException('No tiene permisos para modificar esta solicitud.');
        }
    }
}
