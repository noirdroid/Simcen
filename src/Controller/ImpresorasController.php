<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Impresoras Controller
 *
 * @property \App\Model\Table\ImpresorasTable $Impresoras
 */
class ImpresorasController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Tipoimpresoras', 'Marcas']
        ];
        $impresoras = $this->paginate($this->Impresoras);

        $this->set(compact('impresoras'));
        $this->set('_serialize', ['impresoras']);
    }

    /**
     * View method
     *
     * @param string|null $id Impresora id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $impresora = $this->Impresoras->get($id, [
            'contain' => ['Tipoimpresoras', 'Marcas', 'Formatos', 'Solicitudes']
        ]);

        $this->set('impresora', $impresora);
        $this->set('_serialize', ['impresora']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $impresora = $this->Impresoras->newEmptyEntity();
        if ($this->request->is('post')) {
            $impresora = $this->Impresoras->patchEntity($impresora, $this->request->getData());
            if ($this->Impresoras->save($impresora)) {
                $this->Flash->success(__('La impresora ha sido guardada.'));

                $this->RegistrarTraza(1, 'Impresoras', $impresora->id);

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('La impresora no se pudo guardar. Por favor, pruebe de nuevo.'));
        }
        $tipoimpresoras = $this->Impresoras->Tipoimpresoras->find('list', ['limit' => 200]);
        $marcas = $this->Impresoras->Marcas->find('list', ['limit' => 200]);
        $formatos = $this->Impresoras->Formatos->find('list', ['limit' => 200]);
        $this->set(compact('impresora', 'tipoimpresoras', 'marcas', 'formatos'));
        $this->set('_serialize', ['impresora']);

    }

    /**
     * Edit method
     *
     * @param string|null $id Impresora id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */

    public function edit($id = null)
    {
        $impresora = $this->Impresoras->get($id, [
            'contain' => ['Formatos']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $impresora = $this->Impresoras->patchEntity($impresora, $this->request->getData());
            if ($this->Impresoras->save($impresora)) {
                $this->Flash->success(__('La impresora ha sido guardada.'));

                $this->RegistrarTraza(2, 'Impresoras', $impresora->id);

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('La impresora no se pudo guardar. Por favor, pruebe de nuevo.'));
        }
        $tipoimpresoras = $this->Impresoras->Tipoimpresoras->find('list', ['limit' => 200]);
        $marcas = $this->Impresoras->Marcas->find('list', ['limit' => 200]);
        $formatos = $this->Impresoras->Formatos->find('list', ['limit' => 200]);
        $this->set(compact('impresora', 'tipoimpresoras', 'marcas', 'formatos'));
        $this->set('_serialize', ['impresora']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Impresora id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $impresora = $this->Impresoras->get($id);
        if ($this->Impresoras->delete($impresora)) {
            $this->Flash->success(__('La impresora ha sido borrada.'));

            $this->RegistrarTraza(3, 'Impresoras', $impresora->id);

        } else {
            $this->Flash->error(__('La impresora no se pudo eliminar. Por favor, pruebe de nuevo.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
