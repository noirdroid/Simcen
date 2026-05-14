<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Motivosrechazos Controller
 *
 * @property \App\Model\Table\MotivosrechazosTable $Motivosrechazos
 */
class MotivosrechazosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $motivosrechazos = $this->paginate($this->Motivosrechazos);

        $this->set(compact('motivosrechazos'));
        $this->set('_serialize', ['motivosrechazos']);
    }

    /**
     * View method
     *
     * @param string|null $id Motivosrechazo id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $motivosrechazo = $this->Motivosrechazos->get($id, [
            'contain' => ['Solicitudes']
        ]);

        $this->set('motivosrechazo', $motivosrechazo);
        $this->set('_serialize', ['motivosrechazo']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $motivosrechazo = $this->Motivosrechazos->newEmptyEntity();
        if ($this->request->is('post')) {
            $motivosrechazo = $this->Motivosrechazos->patchEntity($motivosrechazo, $this->request->getData());
            if ($this->Motivosrechazos->save($motivosrechazo)) {
                $this->Flash->success(__('The motivosrechazo has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The motivosrechazo could not be saved. Please, try again.'));
        }
        $this->set(compact('motivosrechazo'));
        $this->set('_serialize', ['motivosrechazo']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Motivosrechazo id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $motivosrechazo = $this->Motivosrechazos->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $motivosrechazo = $this->Motivosrechazos->patchEntity($motivosrechazo, $this->request->getData());
            if ($this->Motivosrechazos->save($motivosrechazo)) {
                $this->Flash->success(__('The motivosrechazo has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The motivosrechazo could not be saved. Please, try again.'));
        }
        $this->set(compact('motivosrechazo'));
        $this->set('_serialize', ['motivosrechazo']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Motivosrechazo id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $motivosrechazo = $this->Motivosrechazos->get($id);
        if ($this->Motivosrechazos->delete($motivosrechazo)) {
            $this->Flash->success(__('The motivosrechazo has been deleted.'));
        } else {
            $this->Flash->error(__('The motivosrechazo could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
