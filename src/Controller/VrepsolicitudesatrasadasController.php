<?php


namespace App\Controller;

/**
 * Vrepsolicitudesatrasadas Controller
 *
 * @property \App\Model\Table\VrepsolicitudesatrasadasTable $Vrepsolicitudesatrasadas
 * @method \App\Model\Entity\Vrepsolicitudesatrasada[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class VrepsolicitudesatrasadasController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $vrepsolicitudesatrasadas = $this->paginate($this->Vrepsolicitudesatrasadas);

        $this->set(compact('vrepsolicitudesatrasadas'));
    }

    /**
     * View method
     *
     * @param string|null $id Vrepsolicitudesatrasada id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $vrepsolicitudesatrasada = $this->Vrepsolicitudesatrasadas->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('vrepsolicitudesatrasada'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $vrepsolicitudesatrasada = $this->Vrepsolicitudesatrasadas->newEmptyEntity();
        if ($this->request->is('post')) {
            $vrepsolicitudesatrasada = $this->Vrepsolicitudesatrasadas->patchEntity($vrepsolicitudesatrasada, $this->request->getData());
            if ($this->Vrepsolicitudesatrasadas->save($vrepsolicitudesatrasada)) {
                $this->Flash->success(__('The vrepsolicitudesatrasada has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepsolicitudesatrasada could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepsolicitudesatrasada'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Vrepsolicitudesatrasada id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $vrepsolicitudesatrasada = $this->Vrepsolicitudesatrasadas->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $vrepsolicitudesatrasada = $this->Vrepsolicitudesatrasadas->patchEntity($vrepsolicitudesatrasada, $this->request->getData());
            if ($this->Vrepsolicitudesatrasadas->save($vrepsolicitudesatrasada)) {
                $this->Flash->success(__('The vrepsolicitudesatrasada has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepsolicitudesatrasada could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepsolicitudesatrasada'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Vrepsolicitudesatrasada id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $vrepsolicitudesatrasada = $this->Vrepsolicitudesatrasadas->get($id);
        if ($this->Vrepsolicitudesatrasadas->delete($vrepsolicitudesatrasada)) {
            $this->Flash->success(__('The vrepsolicitudesatrasada has been deleted.'));
        } else {
            $this->Flash->error(__('The vrepsolicitudesatrasada could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function pdf()
    {


        $this->viewBuilder()->setLayout('ajax');
      //  $this->response->type('application/pdf');


        $dat = $this->Vrepsolicitudesatrasadas->find('all');
        $this->set('contenido', $dat);
    }
}
