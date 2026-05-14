<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Vauxcantsolencolaxespecialidades Controller
 *
 * @property \App\Model\Table\VauxcantsolencolaxespecialidadesTable $Vauxcantsolencolaxespecialidades
 */
class VauxcantsolencolaxespecialidadesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $vauxcantsolencolaxespecialidades = $this->paginate($this->Vauxcantsolencolaxespecialidades);

        $this->set(compact('vauxcantsolencolaxespecialidades'));
        $this->set('_serialize', ['vauxcantsolencolaxespecialidades']);
    }

    /**
     * View method
     *
     * @param string|null $id Vauxcantsolencolaxespecialidade id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $vauxcantsolencolaxespecialidade = $this->Vauxcantsolencolaxespecialidades->get($id, [
            'contain' => []
        ]);

        $this->set('vauxcantsolencolaxespecialidade', $vauxcantsolencolaxespecialidade);
        $this->set('_serialize', ['vauxcantsolencolaxespecialidade']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $vauxcantsolencolaxespecialidade = $this->Vauxcantsolencolaxespecialidades->newEmptyEntity();
        if ($this->request->is('post')) {
            $vauxcantsolencolaxespecialidade = $this->Vauxcantsolencolaxespecialidades->patchEntity($vauxcantsolencolaxespecialidade, $this->request->getData());
            if ($this->Vauxcantsolencolaxespecialidades->save($vauxcantsolencolaxespecialidade)) {
                $this->Flash->success(__('The vauxcantsolencolaxespecialidade ha sido salvado.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vauxcantsolencolaxespecialidade no ha sido salvado.'));
        }
        $this->set(compact('vauxcantsolencolaxespecialidade'));
        $this->set('_serialize', ['vauxcantsolencolaxespecialidade']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Vauxcantsolencolaxespecialidade id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $vauxcantsolencolaxespecialidade = $this->Vauxcantsolencolaxespecialidades->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $vauxcantsolencolaxespecialidade = $this->Vauxcantsolencolaxespecialidades->patchEntity($vauxcantsolencolaxespecialidade, $this->request->getData());
            if ($this->Vauxcantsolencolaxespecialidades->save($vauxcantsolencolaxespecialidade)) {
                $this->Flash->success(__('The vauxcantsolencolaxespecialidade ha sido salvado.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vauxcantsolencolaxespecialidade no ha sido salvado.'));
        }
        $this->set(compact('vauxcantsolencolaxespecialidade'));
        $this->set('_serialize', ['vauxcantsolencolaxespecialidade']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Vauxcantsolencolaxespecialidade id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $vauxcantsolencolaxespecialidade = $this->Vauxcantsolencolaxespecialidades->get($id);
        if ($this->Vauxcantsolencolaxespecialidades->delete($vauxcantsolencolaxespecialidade)) {
            $this->Flash->success(__('The vauxcantsolencolaxespecialidade ha sido eliminado.'));
        } else {
            $this->Flash->error(__('The vauxcantsolencolaxespecialidade no ha sido eliminado.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
