<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Vrepcumplimientosareas Controller
 *
 * @property \App\Model\Table\VrepcumplimientosareasTable $Vrepcumplimientosareas
 */
class VrepcumplimientosareasController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $vrepcumplimientosareas = $this->paginate($this->Vrepcumplimientosareas);

        $this->set(compact('vrepcumplimientosareas'));
        $this->set('_serialize', ['vrepcumplimientosareas']);
    }

    /**
     * View method
     *
     * @param string|null $id Vrepcumplimientosarea id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $vrepcumplimientosarea = $this->Vrepcumplimientosareas->get($id, [
            'contain' => []
        ]);

        $this->set('vrepcumplimientosarea', $vrepcumplimientosarea);
        $this->set('_serialize', ['vrepcumplimientosarea']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $vrepcumplimientosarea = $this->Vrepcumplimientosareas->newEmptyEntity();
        if ($this->request->is('post')) {
            $vrepcumplimientosarea = $this->Vrepcumplimientosareas->patchEntity($vrepcumplimientosarea, $this->request->getData());
            if ($this->Vrepcumplimientosareas->save($vrepcumplimientosarea)) {
                $this->Flash->success(__('The vrepcumplimientosarea has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcumplimientosarea could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcumplimientosarea'));
        $this->set('_serialize', ['vrepcumplimientosarea']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Vrepcumplimientosarea id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $vrepcumplimientosarea = $this->Vrepcumplimientosareas->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $vrepcumplimientosarea = $this->Vrepcumplimientosareas->patchEntity($vrepcumplimientosarea, $this->request->getData());
            if ($this->Vrepcumplimientosareas->save($vrepcumplimientosarea)) {
                $this->Flash->success(__('The vrepcumplimientosarea has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcumplimientosarea could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcumplimientosarea'));
        $this->set('_serialize', ['vrepcumplimientosarea']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Vrepcumplimientosarea id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $vrepcumplimientosarea = $this->Vrepcumplimientosareas->get($id);
        if ($this->Vrepcumplimientosareas->delete($vrepcumplimientosarea)) {
            $this->Flash->success(__('The vrepcumplimientosarea has been deleted.'));
        } else {
            $this->Flash->error(__('The vrepcumplimientosarea could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    function graf() {
        $i = 0;
        $categorias = array();
        $valores = array();
        $tecns = array();
        $valtecs = array();
        $this->loadModel('Vrepcumplimientosareasproyectos');
        $depts = $this->Vrepcumplimientosareas->find('all');
        foreach ($depts as $dep):
            $categorias[$i] = $dep['nombre_area'];
            $valores[$i] = $dep['porciento'];
            $tecs = $this->Vrepcumplimientosareasproyectos->find('all', array('conditions'=>'area_id = '.$dep['id']));
            $j = 0;
            foreach ($tecs as $tec):
                $tecns[$i][$j] = $tec['nombre'];
                $valtecs[$i][$j] = $tec['porciento'];
                $j++;
            endforeach;
            $i++;
        endforeach;
        $this->set('categorias', $categorias);
        $this->set('valores', $valores);
        $this->set('tecns', $tecns);
        $this->set('valtecs', $valtecs);

    }
}
