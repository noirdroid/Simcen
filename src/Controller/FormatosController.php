<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Formatos Controller
 *
 * @property \App\Model\Table\FormatosTable $Formatos
 */
class FormatosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $formatos = $this->paginate($this->Formatos);

        $this->set(compact('formatos'));
        $this->set('_serialize', ['formatos']);
    }

    /**
     * View method
     *
     * @param string|null $id Formato id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $formato = $this->Formatos->get($id, [
            'contain' => ['Solicitudes']
        ]);

        $this->set('formato', $formato);
        $this->set('_serialize', ['formato']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $formato = $this->Formatos->newEmptyEntity();
        if ($this->request->is('post')) {
            $formato = $this->Formatos->patchEntity($formato, $this->request->getData());
            if ($this->Formatos->save($formato)) {
                $this->Flash->success(__('El formato ha sido salvado.'));

                $this->RegistrarTraza(1, 'Formatos', $formato->id);

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('EL formato no ha sido salvado.'));
        }
        $this->set(compact('formato'));
        $this->set('_serialize', ['formato']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Formato id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $formato = $this->Formatos->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $formato = $this->Formatos->patchEntity($formato, $this->request->getData());
            if ($this->Formatos->save($formato)) {
                $this->Flash->success(__('El formato ha sido salvado.'));

                $this->RegistrarTraza(2, 'Formatos', $formato->id);

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('El formato no ha sido salvado.'));
        }
        $this->set(compact('formato'));
        $this->set('_serialize', ['formato']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Formato id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $formato = $this->Formatos->get($id);
        if ($this->Formatos->delete($formato)) {
            $this->Flash->success(__('El formato ha sido eliminado.'));
            $this->RegistrarTraza(3, 'Formatos', $formato->id);
        } else {
            $this->Flash->error(__('El formato no ha sido eliminado.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
