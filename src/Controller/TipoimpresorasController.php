<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Tipoimpresoras Controller
 *
 * @property \App\Model\Table\TipoimpresorasTable $Tipoimpresoras
 */
class TipoimpresorasController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $tipoimpresoras = $this->paginate($this->Tipoimpresoras);

        $this->set(compact('tipoimpresoras'));
        $this->set('_serialize', ['tipoimpresoras']);
    }

    /**
     * View method
     *
     * @param string|null $id Tipoimpresora id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $tipoimpresora = $this->Tipoimpresoras->get($id, [
            'contain' => ['Impresoras']
        ]);

        $this->set('tipoimpresora', $tipoimpresora);
        $this->set('_serialize', ['tipoimpresora']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $tipoimpresora = $this->Tipoimpresoras->newEmptyEntity();
        if ($this->request->is('post')) {
            $tipoimpresora = $this->Tipoimpresoras->patchEntity($tipoimpresora, $this->request->getData());
            if ($this->Tipoimpresoras->save($tipoimpresora)) {
                $this->Flash->success(__('El tipoimpresora ha sido salvado.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('El tipoimpresora no ha sido salvado.'));
        }
        $this->set(compact('tipoimpresora'));
        $this->set('_serialize', ['tipoimpresora']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Tipoimpresora id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $tipoimpresora = $this->Tipoimpresoras->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $tipoimpresora = $this->Tipoimpresoras->patchEntity($tipoimpresora, $this->request->getData());
            if ($this->Tipoimpresoras->save($tipoimpresora)) {
                $this->Flash->success(__('El tipoimpresora ha sido salvado.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('El tipoimpresora no ha sido salvado.'));
        }
        $this->set(compact('tipoimpresora'));
        $this->set('_serialize', ['tipoimpresora']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Tipoimpresora id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $tipoimpresora = $this->Tipoimpresoras->get($id);
        if ($this->Tipoimpresoras->delete($tipoimpresora)) {
            $this->Flash->success(__('El tipoimpresora ha sido eliminado.'));
        } else {
            $this->Flash->error(__('El tipoimpresora no ha sido eliminado.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
