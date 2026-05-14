<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Acciones Controller
 *
 * @property \App\Model\Table\AccionesTable $Acciones
 */
class AccionesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $acciones = $this->paginate($this->Acciones);

        $this->set(compact('acciones'));
        $this->set('_serialize', ['acciones']);
    }

    /**
     * View method
     *
     * @param string|null $id Accione id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $accione = $this->Acciones->get($id, [
            'contain' => ['Trazas']
        ]);

        $this->set('accione', $accione);
        $this->set('_serialize', ['accione']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $accione = $this->Acciones->newEmptyEntity();
        if ($this->request->is('post')) {
            $accione = $this->Acciones->patchEntity($accione, $this->request->getData());
            if ($this->Acciones->save($accione)) {
                $this->Flash->success(__('The accione ha sido salvado.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The accione no ha sido salvado.'));
        }
        $this->set(compact('accione'));
        $this->set('_serialize', ['accione']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Accione id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $accione = $this->Acciones->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $accione = $this->Acciones->patchEntity($accione, $this->request->getData());
            if ($this->Acciones->save($accione)) {
                $this->Flash->success(__('La accione ha sido salvado.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('La accione no ha sido salvado.'));
        }
        $this->set(compact('accione'));
        $this->set('_serialize', ['accione']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Accione id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $accione = $this->Acciones->get($id);
        if ($this->Acciones->delete($accione)) {
            $this->Flash->success(__('La accione ha sido eliminado.'));
        } else {
            $this->Flash->error(__('La accione no ha sido eliminado.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
