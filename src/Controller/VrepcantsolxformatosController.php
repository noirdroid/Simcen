<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Vrepcantsolxformatos Controller
 *
 * @property \App\Model\Table\VrepcantsolxformatosTable $Vrepcantsolxformatos
 */
class VrepcantsolxformatosController extends AppController
{

    function graf()
    {
        $datos = $this->Vrepcantsolxformatos->find('all');
        $i = 0;
        $eval = array();
        $cant = array();

        $n = 0;
        foreach ($datos as $dato):
            $cant[$i] = $dato->cant;
            $eval[$i++] = $dato->nombre_formato;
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
        $vrepcantsolxformatos = $this->paginate($this->Vrepcantsolxformatos);

        $this->set(compact('vrepcantsolxformatos'));
        $this->set('_serialize', ['vrepcantsolxformatos']);

        $paramet = $this->getParametros();
        $this->set('paramet', $paramet);
    }

    /**
     * View method
     *
     * @param string|null $id Vrepcantsolxformato id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $vrepcantsolxformato = $this->Vrepcantsolxformatos->get($id, [
            'contain' => []
        ]);

        $this->set('vrepcantsolxformato', $vrepcantsolxformato);
        $this->set('_serialize', ['vrepcantsolxformato']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $vrepcantsolxformato = $this->Vrepcantsolxformatos->newEmptyEntity();
        if ($this->request->is('post')) {
            $vrepcantsolxformato = $this->Vrepcantsolxformatos->patchEntity($vrepcantsolxformato, $this->request->getData());
            if ($this->Vrepcantsolxformatos->save($vrepcantsolxformato)) {
                $this->Flash->success(__('The vrepcantsolxformato has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcantsolxformato could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcantsolxformato'));
        $this->set('_serialize', ['vrepcantsolxformato']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Vrepcantsolxformato id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $vrepcantsolxformato = $this->Vrepcantsolxformatos->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $vrepcantsolxformato = $this->Vrepcantsolxformatos->patchEntity($vrepcantsolxformato, $this->request->getData());
            if ($this->Vrepcantsolxformatos->save($vrepcantsolxformato)) {
                $this->Flash->success(__('The vrepcantsolxformato has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcantsolxformato could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcantsolxformato'));
        $this->set('_serialize', ['vrepcantsolxformato']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Vrepcantsolxformato id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $vrepcantsolxformato = $this->Vrepcantsolxformatos->get($id);
        if ($this->Vrepcantsolxformatos->delete($vrepcantsolxformato)) {
            $this->Flash->success(__('The vrepcantsolxformato has been deleted.'));
        } else {
            $this->Flash->error(__('The vrepcantsolxformato could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
