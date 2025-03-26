<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Filesystem\Folder;

/**
 * Items Controller
 *
 * @property \App\Model\Table\ItemsTable $Items
 * @method \App\Model\Entity\Item[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ItemsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        //$items = $this->paginate($this->Items);
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $items = $this->paginate($this->Items);
        $user = $this->Authentication->getIdentity();
        $this->set(compact('items','user'));
    }



    /**
     * View method
     *
     * @param string|null $id Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function adminview($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default');

        $item = $this->Items->get($id, [
            'contain' => ['Items'],
        ]);

        $this->set(compact('item'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */

    public function add()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default');
        $user = $this->Authentication->getIdentity();
        if ($user['role'] === 'admin' || $user['role'] === 'superadmin') {
            $item = $this->Items->newEmptyEntity();
            if ($this->request->is('post')) {
                $item = $this->Items->patchEntity($item, $this->request->getData());
                $attachment = $this->request->getData('img', null);
                if ($attachment && $attachment->getSize() > 0) {
                    $imagename = $attachment->getClientFilename();
                    if ($attachment->getError()) {
                        $this->Flash->error($attachment->getError());
                    }
                    $dir = WWW_ROOT . 'uploads';
                    $targetPath = $dir . DS . $imagename;
                    if (!file_exists($dir)) {
                        if (mkdir($dir)) {
                            $this->Flash->error(__('The' . $dir . ' dir no exits Please, try again.'));
                        }
                    }
                    $newPath = '/uploads/' . $imagename;
                    $attachment->moveTo($targetPath);
                    $item->imageSrc = $newPath;
                }
                if ($this->Items->save($item)) {
                    $this->Flash->success(__('The item has been saved.'));

                    return $this->redirect(['action' => 'adminindex']);
                }
                $this->Flash->error(__('The item could not be saved. Please, try again.'));
            }
            $this->set(compact('item'));
        }
    }

    /**
     * Edit method
     *
     * @param string|null $id Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default');

        $item = $this->Items->get($id, [
            'contain' => [],
        ]);
        $user = $this->Authentication->getIdentity();
        if ($user['role'] === 'admin' || $user['role'] === 'superadmin') {
            if ($this->request->is(['patch', 'post', 'put'])) {
                $item = $this->Items->patchEntity($item, $this->request->getData());
                $attachment = $this->request->getData('img', null);
                if ($attachment && $attachment->getSize() > 0) {
                    $imagename = $attachment->getClientFilename();
                    if ($attachment->getError()) {
                        $this->Flash->error($attachment->getError());
                    }
                    $dir = WWW_ROOT . 'uploads';
                    $targetPath = $dir . DS . $imagename;
                    if (!file_exists($dir)) {
                        if (mkdir($dir)) {
                            $this->Flash->error(__('The' . $dir . ' dir no exits Please, try again.'));
                        }
                    }
                    $newPath = '/uploads/' . $imagename;
                    $attachment->moveTo($targetPath);
                    $item->imageSrc = $newPath;
                }
                if ($this->Items->save($item)) {
                    $this->Flash->success(__('The item has been saved.'));

                    return $this->redirect(['action' => 'adminindex']);
                }
                $this->Flash->error(__('The item could not be saved. Please, try again.'));
            }
            $this->set(compact('item'));
        }
    }

    /**
     * Delete method
     *
     * @param string|null $id Item id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if ($user['role'] === 'admin' || $user['role'] === 'superadmin') {
            $this->request->allowMethod(['post', 'delete']);
            $item = $this->Items->get($id);
            if ($this->Items->delete($item)) {
                $this->Flash->success(__('The item has been deleted.'));
            } else {
                $this->Flash->error(__('The item could not be deleted. Please, try again.'));
            }
        }

        return $this->redirect(['action' => 'index']);
    }
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['view','index','adminview',ItemsController::class . '::index']);
    }

    public function adminindex()
    {
        //$items = $this->paginate($this->Items);
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default');
        $user = $this->Authentication->getIdentity();
        if ($user['role'] === 'admin' || $user['role'] === 'superadmin') {
            $items = $this->paginate($this->Items);
            $user = $this->Authentication->getIdentity();
            $this->set(compact('items', 'user'));
        }
        else{
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
    }






}
