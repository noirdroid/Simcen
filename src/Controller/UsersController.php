<?php
declare(strict_types=1);

namespace App\Controller;

class UsersController extends AppController
{
    public function login()
    {
        $this->viewBuilder()->setLayout('autenticar');

        if ($this->getAuthUser()) {
            return $this->redirect(['controller' => 'Menus', 'action' => 'index']);
        }

        if ($this->request->is('post')) {
            $username = trim((string)$this->request->getData('username'));
            $password = (string)$this->request->getData('password');

            $user = $this->Users->find()
                ->contain(['Areas', 'Especialidades', 'Roles', 'Tipousuarios'])
                ->where(['Users.username' => $username, 'Users.activo' => 1])
                ->first();

            if ($user && password_verify($password, (string)$user->password)) {
                $userData = $user->toArray();
                $this->setAuthUser($userData);

                if (password_verify('Empi2024*', (string)$user->password)) {
                    return $this->redirect(['action' => 'editpass', $user->id]);
                }

                return $this->redirect(['controller' => 'Menus', 'action' => 'index']);
            }

            $this->Flash->error(__('Nombre de usuario y/o contrasena incorrecta.'));
        }

        return null;
    }

    public function logout()
    {
        $this->clearAuthUser();
        return $this->redirect(['action' => 'login']);
    }

    public function index()
    {
        $data = [];
        if ($this->request->is(['post', 'put', 'patch'])) {
            $data = (array)$this->request->getData();
        } else {
            $data = (array)$this->request->getQueryParams();
        }

        $conditions = [];
        if (!empty($data['nombre'])) {
            $conditions['Users.nombre LIKE'] = '%' . trim((string)$data['nombre']) . '%';
        }
        if (!empty($data['username'])) {
            $conditions['Users.username LIKE'] = '%' . trim((string)$data['username']) . '%';
        }
        if (!empty($data['especialidade_id'])) {
            $conditions['Users.especialidade_id'] = (int)$data['especialidade_id'];
        }
        if (!empty($data['area_id'])) {
            $conditions['Users.area_id'] = (int)$data['area_id'];
        }
        if (!empty($data['role_id'])) {
            $conditions['Users.role_id'] = (int)$data['role_id'];
        }
        if ($data !== [] && isset($data['activo']) && $data['activo'] !== '') {
            $conditions['Users.activo'] = (int)$data['activo'];
        }

        $schemaColumns = $this->Users->getSchema()->columns();
        $dateField = null;
        if (in_array('created', $schemaColumns, true)) {
            $dateField = 'created';
        } elseif (in_array('fecha_creacion', $schemaColumns, true)) {
            $dateField = 'fecha_creacion';
        }

        if ($dateField !== null) {
            if (!empty($data['desde'])) {
                $conditions['Users.' . $dateField . ' >='] = $data['desde'] . ' 00:00:00';
            }
            if (!empty($data['hasta'])) {
                $conditions['Users.' . $dateField . ' <='] = $data['hasta'] . ' 23:59:59';
            }
        }

        $this->paginate = [
            'contain' => ['Areas', 'Especialidades', 'Tipousuarios', 'Roles'],
            'order' => ['Users.nombre' => 'ASC'],
            'conditions' => $conditions,
        ];

        $users = $this->paginate($this->Users);
        $areas = $this->Users->Areas->find('list', ['order' => ['Areas.nombre_area' => 'ASC']])->toArray();
        $especialidades = $this->Users->Especialidades->find('list', ['order' => ['Especialidades.nombre' => 'ASC']])->toArray();
        $roles = $this->Users->Roles->find('list', ['order' => ['Roles.descripcion' => 'ASC']])->toArray();
        $this->set(compact('users', 'areas', 'especialidades', 'roles', 'data', 'dateField'));
    }

    public function view($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => ['Areas', 'Especialidades', 'Roles', 'Tipousuarios'],
        ]);

        $this->set(compact('user'));
    }

    public function resetpw($id = null)
    {
        $user = $this->Users->get($id);
        $user->password = 'Empi2024*';

        if ($this->Users->save($user)) {
            $this->RegistrarTraza(2, 'Users', $user->id);
            $this->Flash->success(__('Se restablecio la contrasena del usuario.'));
        } else {
            $this->Flash->error(__('No fue posible restablecer la contrasena.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            $user->password = 'Empi2024*';
            $user->activo = 1;

            if ($this->Users->save($user)) {
                $this->RegistrarTraza(1, 'Users', $user->id);
                $this->Flash->success(__('El usuario fue registrado.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('El usuario no pudo registrarse.'));
        }

        $this->setUserFormOptions($user);
    }

    public function edit($id = null)
    {
        $user = $this->Users->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            unset($data['password'], $data['npassword'], $data['confirm_password']);
            $user = $this->Users->patchEntity($user, $data);

            if ($this->Users->save($user)) {
                $this->RegistrarTraza(2, 'Users', $user->id);
                $this->Flash->success(__('El usuario fue actualizado.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('El usuario no pudo actualizarse.'));
        }

        $this->setUserFormOptions($user);
        $this->render('add');
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);

        if ($this->Users->delete($user)) {
            $this->RegistrarTraza(3, 'Users', $user->id);
            $this->Flash->success(__('El usuario fue eliminado.'));
        } else {
            $this->Flash->error(__('El usuario no pudo eliminarse.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function desactivar($id = null)
    {
        return $this->changeActiveState($id, false);
    }

    public function activar($id = null)
    {
        return $this->changeActiveState($id, true);
    }

    public function editpass($id = null)
    {
        $user = $this->Users->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $newPassword = (string)$this->request->getData('npassword');
            $confirm = (string)$this->request->getData('confirm_password');

            if ($newPassword === '' || $newPassword !== $confirm) {
                $this->Flash->error(__('Las contrasenas no coinciden.'));
            } else {
                $user->password = $newPassword;
                if ($this->Users->save($user)) {
                    $fresh = $this->Users->get($user->id)->toArray();
                    $this->setAuthUser($fresh);
                    $this->RegistrarTraza(2, 'Users', $user->id);
                    $this->Flash->success(__('La contrasena fue actualizada.'));
                    return $this->redirect(['controller' => 'Menus', 'action' => 'index']);
                }

                $this->Flash->error(__('La contrasena no pudo actualizarse.'));
            }
        }

        $this->set(compact('user'));
    }

    public function cambiarmipass()
    {
        $userId = (int)$this->getAuthUser('id');
        $user = $this->Users->get($userId);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $currentPassword = (string)$this->request->getData('vieja');
            $newPassword = (string)$this->request->getData('npassword');
            $confirm = (string)$this->request->getData('confirm_password');

            if (!password_verify($currentPassword, (string)$user->password)) {
                $this->Flash->error(__('La contrasena actual no coincide.'));
            } elseif ($newPassword === '' || $newPassword !== $confirm) {
                $this->Flash->error(__('Las contrasenas nuevas no coinciden.'));
            } else {
                $user->password = $newPassword;
                if ($this->Users->save($user)) {
                    $fresh = $this->Users->get($userId)->toArray();
                    $this->setAuthUser($fresh);
                    $this->RegistrarTraza(2, 'Users', $user->id);
                    $this->Flash->success(__('La contrasena fue guardada satisfactoriamente.'));
                    return $this->redirect(['controller' => 'Menus', 'action' => 'index']);
                }
                $this->Flash->error(__('La contrasena no pudo guardarse.'));
            }
        }

        $this->set(compact('user'));
    }

    public function isAuthorized(): bool
    {
        return (string)$this->getAuthUser('role_id') === '1';
    }

    protected function changeActiveState($id, bool $active)
    {
        $user = $this->Users->get($id);
        $user->activo = $active ? 1 : 0;

        if ($this->Users->save($user)) {
            $this->RegistrarTraza(2, 'Users', $user->id);
            $this->Flash->success($active ? __('El usuario fue activado.') : __('El usuario fue desactivado.'));
        } else {
            $this->Flash->error(__('No fue posible cambiar el estado del usuario.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    protected function setUserFormOptions($user): void
    {
        $areas = $this->Users->Areas->find('list', ['order' => ['Areas.nombre_area' => 'ASC']])->toArray();
        $especialidades = $this->Users->Especialidades->find('list', ['order' => ['Especialidades.nombre' => 'ASC']])->toArray();
        $tipousuarios = $this->Users->Tipousuarios->find('list', ['order' => ['Tipousuarios.nombre' => 'ASC']])->toArray();
        $roles = $this->Users->Roles->find('list', ['order' => ['Roles.descripcion' => 'ASC']])->toArray();
        $this->set(compact('user', 'areas', 'especialidades', 'roles', 'tipousuarios'));
    }
}
