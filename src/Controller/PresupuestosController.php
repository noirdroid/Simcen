<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Presupuestos Controller
 *
 * @property \App\Model\Table\PresupuestosTable $Presupuestos
 */
class PresupuestosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Areas', 'Proyectos', 'Meses']
        ];
        $presupuestos = $this->paginate($this->Presupuestos);

        $this->set(compact('presupuestos'));
        $this->set('_serialize', ['presupuestos']);
    }

    /**
     * View method
     *
     * @param string|null $id Presupuesto id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $presupuesto = $this->Presupuestos->get($id, [
            'contain' => ['Areas', 'Proyectos', 'Meses']
        ]);

        $this->set('presupuesto', $presupuesto);
        $this->set('_serialize', ['presupuesto']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add($area_id = null)
    {
        $presupuesto = $this->Presupuestos->newEmptyEntity();
        $presupuesto->area_id = $area_id;
        if ($this->request->is('post')) {
            $presupuesto = $this->Presupuestos->patchEntity($presupuesto, $this->request->getData());
            if ($this->Presupuestos->save($presupuesto)) {
                $this->Flash->success(__('El presupuesto ha sido agregado.'));

                return $this->redirect(['controller' => 'areas', 'action' => 'view', $presupuesto->area_id]);
            }
            $this->Flash->error(__('El presupuesto no pudo ser agregado. Por favor, inténtelo de nuevo.'));
        }
        $areas = $this->Presupuestos->Areas->find('list', ['limit' => 500]);
        $proyectos = $this->Presupuestos->Proyectos->find('list', ['limit' => 500]);
        $meses = $this->Presupuestos->Meses->find('list', ['limit' => 500, 'conditions'=>'Meses.id >= Month(now())']);
        $this->set(compact('presupuesto', 'areas', 'proyectos', 'meses'));
        $this->set('_serialize', ['presupuesto']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Presupuesto id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $presupuesto = $this->Presupuestos->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $presupuesto = $this->Presupuestos->patchEntity($presupuesto, $this->request->getData());
            if ($this->Presupuestos->save($presupuesto)) {
                $this->Flash->success(__('El presupuesto ha sido agregado.'));

                return $this->redirect(['controller' => 'areas', 'action' => 'view', $presupuesto->area_id]);
            }
            $this->Flash->error(__('El presupuesto no pudo ser agregado. Por favor, inténtelo de nuevo.'));
        }
        $areas = $this->Presupuestos->Areas->find('list', ['limit' => 500]);
        $proyectos = $this->Presupuestos->Proyectos->find('list', ['limit' => 500]);
        $meses = $this->Presupuestos->Meses->find('list', ['limit' => 500]);
        $this->set(compact('presupuesto', 'areas', 'proyectos', 'meses'));
        $this->set('_serialize', ['presupuesto']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Presupuesto id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $presupuesto = $this->Presupuestos->get($id);
        if ($this->Presupuestos->delete($presupuesto)) {
            $this->Flash->success(__('El presupuesto ha sido eliminado.'));
        } else {
            $this->Flash->error(__('El presupuesto no pudo ser eliminado. Por favor, inténtelo de nuevo.'));
        }

        return $this->redirect(['controller' => 'areas', 'action' => 'view', $presupuesto->area_id]);
    }
}
