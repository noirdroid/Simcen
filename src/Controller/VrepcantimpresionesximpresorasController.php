<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Vrepcantimpresionesximpresoras Controller
 *
 * @property \App\Model\Table\VrepcantimpresionesximpresorasTable $Vrepcantimpresionesximpresoras
 */
class VrepcantimpresionesximpresorasController extends AppController
{

    function graf()
    {
        $datos = $this->Vrepcantimpresionesximpresoras->find('all');
        $i = 0;
        $eval = array();
        $cant = array();

        $n = 0;
        foreach ($datos as $dato):
            $cant[$i] = $dato->cant;
            $eval[$i++] = $dato->nombre_impresora;
        endforeach;

        $this->set('cant', $cant);
        $this->set('eval', $eval);

    }
    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $vrepcantimpresionesximpresoras = $this->paginate($this->Vrepcantimpresionesximpresoras);

        $this->set(compact('vrepcantimpresionesximpresoras'));
        $this->set('_serialize', ['vrepcantimpresionesximpresoras']);
    }

    /**
     * View method
     *
     * @param string|null $id Vrepcantimpresionesximpresora id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $vrepcantimpresionesximpresora = $this->Vrepcantimpresionesximpresoras->get($id, [
            'contain' => []
        ]);

        $this->set('vrepcantimpresionesximpresora', $vrepcantimpresionesximpresora);
        $this->set('_serialize', ['vrepcantimpresionesximpresora']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $vrepcantimpresionesximpresora = $this->Vrepcantimpresionesximpresoras->newEmptyEntity();
        if ($this->request->is('post')) {
            $vrepcantimpresionesximpresora = $this->Vrepcantimpresionesximpresoras->patchEntity($vrepcantimpresionesximpresora, $this->request->getData());
            if ($this->Vrepcantimpresionesximpresoras->save($vrepcantimpresionesximpresora)) {
                $this->Flash->success(__('The vrepcantimpresionesximpresora has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcantimpresionesximpresora could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcantimpresionesximpresora'));
        $this->set('_serialize', ['vrepcantimpresionesximpresora']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Vrepcantimpresionesximpresora id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $vrepcantimpresionesximpresora = $this->Vrepcantimpresionesximpresoras->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $vrepcantimpresionesximpresora = $this->Vrepcantimpresionesximpresoras->patchEntity($vrepcantimpresionesximpresora, $this->request->getData());
            if ($this->Vrepcantimpresionesximpresoras->save($vrepcantimpresionesximpresora)) {
                $this->Flash->success(__('The vrepcantimpresionesximpresora has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcantimpresionesximpresora could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcantimpresionesximpresora'));
        $this->set('_serialize', ['vrepcantimpresionesximpresora']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Vrepcantimpresionesximpresora id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $vrepcantimpresionesximpresora = $this->Vrepcantimpresionesximpresoras->get($id);
        if ($this->Vrepcantimpresionesximpresoras->delete($vrepcantimpresionesximpresora)) {
            $this->Flash->success(__('The vrepcantimpresionesximpresora has been deleted.'));
        } else {
            $this->Flash->error(__('The vrepcantimpresionesximpresora could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
