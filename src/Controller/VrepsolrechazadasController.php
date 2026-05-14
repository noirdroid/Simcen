<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Vrepsolrechazadas Controller
 *
 * @property \App\Model\Table\VrepsolrechazadasTable $Vrepsolrechazadas
 */
class VrepsolrechazadasController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $query = $this->Vrepsolrechazadas->find()
            ->select([
                'id' => 'Vrepsolrechazadas.id',
                'fecha_envio' => 'Vrepsolrechazadas.fecha_envio',
                'nombre_fichero' => 'Vrepsolrechazadas.nombre_fichero',
                'cantidad_copias' => 'Vrepsolrechazadas.cantidad_copias',
                'especialidad' => 'Vrepsolrechazadas.especialidad',
                'usuario' => 'Vrepsolrechazadas.usuario',
                'motivo_rechazo' => 'COALESCE(mr.nombre, \'\')',
            ])
            ->leftJoin(['s' => 'solicitudes'], 's.id = Vrepsolrechazadas.id')
            ->leftJoin(['mr' => 'motivosrechazos'], 'mr.id = s.motivosrechazo_id')
            ->orderDesc('Vrepsolrechazadas.fecha_envio')
            ->orderDesc('Vrepsolrechazadas.id');

        $vrepsolrechazadas = $this->paginate($query);

        $this->set(compact('vrepsolrechazadas'));
        $this->set('_serialize', ['vrepsolrechazadas']);
    }

    /**
     * View method
     *
     * @param string|null $id Vrepsolrechazada id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $vrepsolrechazada = $this->Vrepsolrechazadas->get($id, [
            'contain' => []
        ]);

        $this->set('vrepsolrechazada', $vrepsolrechazada);
        $this->set('_serialize', ['vrepsolrechazada']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $vrepsolrechazada = $this->Vrepsolrechazadas->newEmptyEntity();
        if ($this->request->is('post')) {
            $vrepsolrechazada = $this->Vrepsolrechazadas->patchEntity($vrepsolrechazada, $this->request->getData());
            if ($this->Vrepsolrechazadas->save($vrepsolrechazada)) {
                $this->Flash->success(__('The vrepsolrechazada has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepsolrechazada could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepsolrechazada'));
        $this->set('_serialize', ['vrepsolrechazada']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Vrepsolrechazada id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $vrepsolrechazada = $this->Vrepsolrechazadas->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $vrepsolrechazada = $this->Vrepsolrechazadas->patchEntity($vrepsolrechazada, $this->request->getData());
            if ($this->Vrepsolrechazadas->save($vrepsolrechazada)) {
                $this->Flash->success(__('The vrepsolrechazada has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepsolrechazada could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepsolrechazada'));
        $this->set('_serialize', ['vrepsolrechazada']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Vrepsolrechazada id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $vrepsolrechazada = $this->Vrepsolrechazadas->get($id);
        if ($this->Vrepsolrechazadas->delete($vrepsolrechazada)) {
            $this->Flash->success(__('The vrepsolrechazada has been deleted.'));
        } else {
            $this->Flash->error(__('The vrepsolrechazada could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function pdf()
    {
        $this->viewBuilder()->setLayout('ajax');
        $dat = $this->Vrepsolrechazadas->find()
            ->select([
                'id' => 'Vrepsolrechazadas.id',
                'fecha_envio' => 'Vrepsolrechazadas.fecha_envio',
                'nombre_fichero' => 'Vrepsolrechazadas.nombre_fichero',
                'cantidad_copias' => 'Vrepsolrechazadas.cantidad_copias',
                'especialidad' => 'Vrepsolrechazadas.especialidad',
                'usuario' => 'Vrepsolrechazadas.usuario',
                'motivo_rechazo' => 'COALESCE(mr.nombre, \'\')',
            ])
            ->leftJoin(['s' => 'solicitudes'], 's.id = Vrepsolrechazadas.id')
            ->leftJoin(['mr' => 'motivosrechazos'], 'mr.id = s.motivosrechazo_id')
            ->orderDesc('Vrepsolrechazadas.fecha_envio')
            ->orderDesc('Vrepsolrechazadas.id')
            ->all()
            ->toList();
        $this->set('contenido', $dat);
    }
}
