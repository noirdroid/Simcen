<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Tipousuarios Controller
 *
 * @property \App\Model\Table\TipousuariosTable $Tipousuarios
 */
class TipousuariosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $tipousuarios = $this->paginate($this->Tipousuarios);

        $this->set(compact('tipousuarios'));
        $this->set('_serialize', ['tipousuarios']);
    }

    /**
     * View method
     *
     * @param string|null $id Tipousuario id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $tipousuario = $this->Tipousuarios->get($id, [
            'contain' => ['Clasificaciones', 'Users']
        ]);

        $this->set('tipousuario', $tipousuario);
        $this->set('_serialize', ['tipousuario']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $tipousuario = $this->Tipousuarios->newEmptyEntity();
        if ($this->request->is('post')) {
            $tipousuario = $this->Tipousuarios->patchEntity($tipousuario, $this->request->getData());
            if ($this->Tipousuarios->save($tipousuario)) {
                $this->Flash->success(__('The tipousuario has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The tipousuario could not be saved. Please, try again.'));
        }
        $clasificaciones = $this->Tipousuarios->Clasificaciones->find('list', ['limit' => 200]);
        $this->set(compact('tipousuario', 'clasificaciones'));
        $this->set('_serialize', ['tipousuario']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Tipousuario id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $tipousuario = $this->Tipousuarios->get($id, [
            'contain' => ['Clasificaciones']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $tipousuario = $this->Tipousuarios->patchEntity($tipousuario, $this->request->getData());
            if ($this->Tipousuarios->save($tipousuario)) {
                $this->Flash->success(__('The tipousuario has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The tipousuario could not be saved. Please, try again.'));
        }
        $clasificaciones = $this->Tipousuarios->Clasificaciones->find('list', ['limit' => 200]);
        $this->set(compact('tipousuario', 'clasificaciones'));
        $this->set('_serialize', ['tipousuario']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Tipousuario id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $tipousuario = $this->Tipousuarios->get($id);
        if ($this->Tipousuarios->delete($tipousuario)) {
            $this->Flash->success(__('The tipousuario has been deleted.'));
        } else {
            $this->Flash->error(__('The tipousuario could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
