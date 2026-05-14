<?php


namespace App\Controller;

/**
 * Vrepcantsolxespecilalidades Controller
 *
 * @property \App\Model\Table\VrepcantsolxespecilalidadesTable $Vrepcantsolxespecilalidades
 * @method \App\Model\Entity\Vrepcantsolxespecilalidade[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class VrepcantsolxespecilalidadesController extends AppController
{
    function graf()
    {
        $ues = $this->Vrepcantsolxespecilalidades->find('all');

        $nombres = array();
        $cantidad = array();
        $cantidad_cola = array();

        $i = 0;

        foreach ($ues as $ue):

            $cantidad[$i] = $ue->cant_total_semana;
            $cantidad_cola[$i] = $ue->cant_cola;
            $nombres[$i++] = $ue->nombre;

        endforeach;

        $this->set('nombres', $nombres);
        $this->set('cantidad', $cantidad);
        $this->set('cantidad_cola', $cantidad_cola);

    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $vrepcantsolxespecilalidades = $this->paginate($this->Vrepcantsolxespecilalidades);

        $this->set(compact('vrepcantsolxespecilalidades'));
    }

    /**
     * View method
     *
     * @param string|null $id Vrepcantsolxespecilalidade id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $vrepcantsolxespecilalidade = $this->Vrepcantsolxespecilalidades->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('vrepcantsolxespecilalidade'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $vrepcantsolxespecilalidade = $this->Vrepcantsolxespecilalidades->newEmptyEntity();
        if ($this->request->is('post')) {
            $vrepcantsolxespecilalidade = $this->Vrepcantsolxespecilalidades->patchEntity($vrepcantsolxespecilalidade, $this->request->getData());
            if ($this->Vrepcantsolxespecilalidades->save($vrepcantsolxespecilalidade)) {
                $this->Flash->success(__('The vrepcantsolxespecilalidade has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcantsolxespecilalidade could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcantsolxespecilalidade'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Vrepcantsolxespecilalidade id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $vrepcantsolxespecilalidade = $this->Vrepcantsolxespecilalidades->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $vrepcantsolxespecilalidade = $this->Vrepcantsolxespecilalidades->patchEntity($vrepcantsolxespecilalidade, $this->request->getData());
            if ($this->Vrepcantsolxespecilalidades->save($vrepcantsolxespecilalidade)) {
                $this->Flash->success(__('The vrepcantsolxespecilalidade has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcantsolxespecilalidade could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcantsolxespecilalidade'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Vrepcantsolxespecilalidade id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $vrepcantsolxespecilalidade = $this->Vrepcantsolxespecilalidades->get($id);
        if ($this->Vrepcantsolxespecilalidades->delete($vrepcantsolxespecilalidade)) {
            $this->Flash->success(__('The vrepcantsolxespecilalidade has been deleted.'));
        } else {
            $this->Flash->error(__('The vrepcantsolxespecilalidade could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
