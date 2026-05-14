<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Vrepcumplimientosproyectos Controller
 *
 * @property \App\Model\Table\VrepcumplimientosproyectosTable $Vrepcumplimientosproyectos
 */
class VrepcumplimientosproyectosController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $vrepcumplimientosproyectos = $this->paginate($this->Vrepcumplimientosproyectos);

        $this->set(compact('vrepcumplimientosproyectos'));
        $this->set('_serialize', ['vrepcumplimientosproyectos']);
    }

    /**
     * View method
     *
     * @param string|null $id Vrepcumplimientosproyecto id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $vrepcumplimientosproyecto = $this->Vrepcumplimientosproyectos->get($id, [
            'contain' => []
        ]);

        $this->set('vrepcumplimientosproyecto', $vrepcumplimientosproyecto);
        $this->set('_serialize', ['vrepcumplimientosproyecto']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $vrepcumplimientosproyecto = $this->Vrepcumplimientosproyectos->newEmptyEntity();
        if ($this->request->is('post')) {
            $vrepcumplimientosproyecto = $this->Vrepcumplimientosproyectos->patchEntity($vrepcumplimientosproyecto, $this->request->getData());
            if ($this->Vrepcumplimientosproyectos->save($vrepcumplimientosproyecto)) {
                $this->Flash->success(__('The vrepcumplimientosproyecto has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcumplimientosproyecto could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcumplimientosproyecto'));
        $this->set('_serialize', ['vrepcumplimientosproyecto']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Vrepcumplimientosproyecto id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $vrepcumplimientosproyecto = $this->Vrepcumplimientosproyectos->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $vrepcumplimientosproyecto = $this->Vrepcumplimientosproyectos->patchEntity($vrepcumplimientosproyecto, $this->request->getData());
            if ($this->Vrepcumplimientosproyectos->save($vrepcumplimientosproyecto)) {
                $this->Flash->success(__('The vrepcumplimientosproyecto has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vrepcumplimientosproyecto could not be saved. Please, try again.'));
        }
        $this->set(compact('vrepcumplimientosproyecto'));
        $this->set('_serialize', ['vrepcumplimientosproyecto']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Vrepcumplimientosproyecto id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $vrepcumplimientosproyecto = $this->Vrepcumplimientosproyectos->get($id);
        if ($this->Vrepcumplimientosproyectos->delete($vrepcumplimientosproyecto)) {
            $this->Flash->success(__('The vrepcumplimientosproyecto has been deleted.'));
        } else {
            $this->Flash->error(__('The vrepcumplimientosproyecto could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    function graf() {
        $i = 0;
        $categorias = array();
        $valores = array();
        $tecns = array();
        $valtecs = array();
        $this->loadModel('Vrepcumplimientosproyectosareas');
        $depts = $this->Vrepcumplimientosproyectos->find('all');
        foreach ($depts as $dep):
            $categorias[$i] = $dep['nombre'];
            $valores[$i] = $dep['porciento'];
            $tecs = $this->Vrepcumplimientosproyectosareas->find('all', array('conditions'=>'proyecto_id = '.$dep['id']));
            $j = 0;
            foreach ($tecs as $tec):
                $tecns[$i][$j] = $tec['nombre_area'];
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
