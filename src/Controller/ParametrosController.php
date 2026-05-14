<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Parametros Controller
 *
 * @property \App\Model\Table\ParametrosTable $Parametros
 */
class ParametrosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $parametros = $this->paginate($this->Parametros);

        $this->set(compact('parametros'));
        $this->set('_serialize', ['parametros']);
    }

    /**
     * View method
     *
     * @param string|null $id Parametro id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $parametro = $this->Parametros->get($id, [
            'contain' => []
        ]);

        $this->set('parametro', $parametro);
        $this->set('_serialize', ['parametro']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $parametro = $this->Parametros->newEmptyEntity();
        if ($this->request->is('post')) {
            $parametro = $this->Parametros->patchEntity($parametro, $this->request->getData());
            if ($this->Parametros->save($parametro)) {
                $this->Flash->success(__('The parametro has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The parametro could not be saved. Please, try again.'));
        }
        $this->set(compact('parametro'));
        $this->set('_serialize', ['parametro']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Parametro id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($origen = null)
    {
        $parametro = $this->Parametros->get(1, [
            'contain' => []
        ]);
        $salva_desde = $parametro->desde;
        $salva_hasta = $parametro->hasta;

        if ($this->request->is(['patch', 'post', 'put'])) {
            $parametro = $this->Parametros->patchEntity($parametro, $this->request->getData());
            //var_dump( $parametro->hasta);
         /*   if ($parametro->desde > $parametro->hasta) {
                $this->Flash->error(__('La fecha del campo desde debe ser menor que la fecha del campo hasta'));
                // $parametro->desde = $salva_desde;
               //  $parametro->hasta = $salva_hasta;
            }
            else {*/
                if ($this->Parametros->save($parametro)) {
                    if ($origen == 1)
                        return $this->redirect(['controller' => 'vrepcantsolxformatos', 'action' => 'index']);
                    if ($origen == 2)
                        return $this->redirect(['controller' => 'vrepcantimpresionesximpresoras', 'action' => 'index']);
                    if ($origen == 3) {
                        return $this->redirect(['controller' => 'vrepsolrechazadas', 'action' => 'index']);
                    }

                    return $this->redirect(['action' => 'index']);
                }
           // }


          //  $this->Flash->error(__('The parametro could not be saved. Please, try again.'));
        }
        $this->set(compact('parametro'));
        $this->set('_serialize', ['parametro']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Parametro id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $parametro = $this->Parametros->get($id);
        if ($this->Parametros->delete($parametro)) {
            $this->Flash->success(__('The parametro has been deleted.'));
        } else {
            $this->Flash->error(__('The parametro could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
