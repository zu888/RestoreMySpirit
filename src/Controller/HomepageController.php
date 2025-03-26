<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Homepage Controller
 *
 * @property \App\Model\Table\HomepageTable $Homepage
 * @method \App\Model\Entity\Homepage[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class HomepageController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $homepage = $this->paginate($this->Homepage);

        $this->set(compact('homepage'));
    }
    public function adminindex()
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }

        $homepage = $this->paginate($this->Homepage);

        $this->set(compact('homepage'));
    }
    /**
     * View method
     *
     * @param string|null $id Homepage id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $homepage = $this->Homepage->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('homepage'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $homepage = $this->Homepage->newEmptyEntity();
        if ($this->request->is('post')) {
            $homepage = $this->Homepage->patchEntity($homepage, $this->request->getData());
            if ($this->Homepage->save($homepage)) {
                $this->Flash->success(__('The homepage has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The homepage could not be saved. Please, try again.'));
        }
        $this->set(compact('homepage'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Homepage id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default');
        $homepage = $this->Homepage->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $homepage = $this->Homepage->patchEntity($homepage, $this->request->getData());

            $attachment = $this->request->getData('firstimg');
            if ($attachment && $attachment->getSize() > 0) {
                $imagename = $attachment->getClientFilename();
                if ($attachment->getError()) {
                    $this->Flash->error($attachment->getError());
                }
                $dir = WWW_ROOT . 'assets/img/homepage';
                $targetPath = $dir . DS . $imagename;
                if (!file_exists($dir)) {
                    if (mkdir($dir)) {
                        $this->Flash->error(__('The' . $dir . ' dir no exits Please, try again.'));
                    }
                }
                $newPath = $imagename;
                $attachment->moveTo($targetPath);
                $homepage->firstimg = $newPath;
            }
            $attachment = $this->request->getData('secondimg');
            if ($attachment && $attachment->getSize() > 0) {
                $imagename = $attachment->getClientFilename();
                if ($attachment->getError()) {
                    $this->Flash->error($attachment->getError());
                }
                $dir = WWW_ROOT . 'assets/img/homepage';
                $targetPath = $dir . DS . $imagename;
                if (!file_exists($dir)) {
                    if (mkdir($dir)) {
                        $this->Flash->error(__('The' . $dir . ' dir no exits Please, try again.'));
                    }
                }
                $newPath = $imagename;
                $attachment->moveTo($targetPath);
                $homepage->secondimg = $newPath;
            }



            if ($this->Homepage->save($homepage)) {
                $this->Flash->success(__('The homepage has been saved.'));

                return $this->redirect(['controller' => 'Homepage', 'action' => 'adminindex']);
            }
            $this->Flash->error(__('The homepage could not be saved. Please, try again.'));
        }
        $this->set(compact('homepage'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Homepage id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $homepage = $this->Homepage->get($id);
        if ($this->Homepage->delete($homepage)) {
            $this->Flash->success(__('The homepage has been deleted.'));
        } else {
            $this->Flash->error(__('The homepage could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
