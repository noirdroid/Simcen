<?php
declare(strict_types=1);


namespace App\Controller;

/**
 * Trazas Controller
 *
 * @property \App\Model\Table\TrazasTable $Trazas
 * @method \App\Model\Entity\Traza[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class TrazasController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $conditions = ['Trazas.activo' => 1];
        if ($this->request->is('post')) {
            $data = (array)$this->request->getData();

            if (!empty($data['tabla'])) {
                $conditions['Trazas.tabla LIKE'] = '%' . trim((string)$data['tabla']) . '%';
            }
            if (!empty($data['desde'])) {
                $conditions['Trazas.fecha >='] = $data['desde'];
            }
            if (!empty($data['hasta'])) {
                $conditions['Trazas.fecha <='] = $data['hasta'];
            }
            if (!empty($data['user_id'])) {
                $conditions['Trazas.user_id'] = (int)$data['user_id'];
            }
            if (!empty($data['accione_id'])) {
                $conditions['Trazas.accione_id'] = (int)$data['accione_id'];
            }
        }
        $this->paginate = [
            'contain' => ['Users', 'Acciones'],
            'order' => ['Trazas.id desc'],
            'conditions' => $conditions,
            'limit'=>10000
        ];
        $this->set('trazas', $this->paginate($this->Trazas));
        $this->set('_serialize', ['trazas']);

        $users = $this->Trazas->Users->find('list', ['limit' => 200, 'order' => ['Users.nombre' => 'ASC']]);
        $acciones = $this->Trazas->Acciones->find('list', ['limit' => 200, 'order' => ['Acciones.descripcion' => 'ASC']]);
        $this->set(compact( 'users','acciones'));
    }

    /**
     * View method
     *
     * @param string|null $id Traza id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $traza = $this->Trazas->get($id, [
            'contain' => ['Users', 'Acciones'],
        ]);

        $this->set(compact('traza'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $traza = $this->Trazas->newEmptyEntity();
        if ($this->request->is('post')) {
            $traza = $this->Trazas->patchEntity($traza, $this->request->getData());
            if ($this->Trazas->save($traza)) {
                $this->Flash->success(__('La traza ha sido salvada.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('La traza no pudo ser salvada.'));
        }
        $users = $this->Trazas->Users->find('list', ['limit' => 200]);
        $acciones = $this->Trazas->Acciones->find('list', ['limit' => 200]);
        $this->set(compact('traza', 'users', 'acciones'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Traza id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $traza = $this->Trazas->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $traza = $this->Trazas->patchEntity($traza, $this->request->getData());
            if ($this->Trazas->save($traza)) {
                $this->Flash->success(__('La traza ha sido salvada.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('La traza no pudo ser salvada.'));
        }
        $users = $this->Trazas->Users->find('list', ['limit' => 200]);
        $acciones = $this->Trazas->Acciones->find('list', ['limit' => 200]);
        $this->set(compact('traza', 'users', 'acciones'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Traza id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $traza = $this->Trazas->get($id);
        if ($this->Trazas->delete($traza)) {
            $this->Flash->success(__('La traza ha sido borrada.'));
        } else {
            $this->Flash->error(__('La traza no pudo ser borrada.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
