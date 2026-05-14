<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Proyectos Controller
 *
 * @property \App\Model\Table\ProyectosTable $Proyectos
 */
class ProyectosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Municipios']
        ];
        $proyectos = $this->paginate($this->Proyectos);

        $this->set(compact('proyectos'));
        $this->set('_serialize', ['proyectos']);
    }

    /**
     * View method
     *
     * @param string|null $id Proyecto id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $proyecto = $this->Proyectos->get($id, [
            'contain' => ['Municipios', 'Presupuestos']
        ]);

        $this->set('proyecto', $proyecto);
        $this->set('_serialize', ['proyecto']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $proyecto = $this->Proyectos->newEmptyEntity();
        if ($this->request->is('post')) {
            $proyecto = $this->Proyectos->patchEntity($proyecto, $this->request->getData());
            if ($this->Proyectos->save($proyecto)) {
                $this->Flash->success(__('El Proyecto ha sido salvado.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('El Proyecto no pudo ser salvado, por favor intentelo de nuevo.'));
        }
        $municipios = $this->Proyectos->Municipios->find('list', ['limit' => 200]);
        $this->set(compact('proyecto', 'municipios'));
        $this->set('_serialize', ['proyecto']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Proyecto id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $proyecto = $this->Proyectos->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $proyecto = $this->Proyectos->patchEntity($proyecto, $this->request->getData());
            if ($this->Proyectos->save($proyecto)) {
                $this->Flash->success(__('El Proyecto ha sido salvado.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('El Proyecto no pudo ser salvado, por favor intentelo de nuevo.'));
        }
        $municipios = $this->Proyectos->Municipios->find('list', ['limit' => 200]);
        $this->set(compact('proyecto', 'municipios'));
        $this->set('_serialize', ['proyecto']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Proyecto id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $proyecto = $this->Proyectos->get($id);
        if ($this->Proyectos->delete($proyecto)) {
            $this->Flash->success(__('The proyecto has been deleted.'));
        } else {
            $this->Flash->error(__('The proyecto could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
