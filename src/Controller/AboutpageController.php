<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Aboutpage Controller
 *
 * @property \App\Model\Table\AboutpageTable $Aboutpage
 * @method \App\Model\Entity\Aboutpage[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class AboutpageController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $aboutpage = $this->paginate($this->Aboutpage);

        $this->set(compact('aboutpage'));
    }
    public function adminindex()
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }

        $aboutpage = $this->paginate($this->Aboutpage);

        $this->set(compact('aboutpage'));
    }
    /**
     * View method
     *
     * @param string|null $id Aboutpage id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $aboutpage = $this->Aboutpage->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('aboutpage'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $aboutpage = $this->Aboutpage->newEmptyEntity();
        if ($this->request->is('post')) {
            $aboutpage = $this->Aboutpage->patchEntity($aboutpage, $this->request->getData());
            if ($this->Aboutpage->save($aboutpage)) {
                $this->Flash->success(__('The aboutpage has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The aboutpage could not be saved. Please, try again.'));
        }
        $this->set(compact('aboutpage'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Aboutpage id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->Authorization->skipAuthorization();
        $aboutpage = $this->Aboutpage->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $aboutpage = $this->Aboutpage->patchEntity($aboutpage, $this->request->getData());
            if ($this->Aboutpage->save($aboutpage)) {
                $this->Flash->success(__('The aboutpage has been saved.'));

                return $this->redirect(['action' => 'adminindex']);
            }
            $this->Flash->error(__('The aboutpage could not be saved. Please, try again.'));
        }
        $this->set(compact('aboutpage'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Aboutpage id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $aboutpage = $this->Aboutpage->get($id);
        if ($this->Aboutpage->delete($aboutpage)) {
            $this->Flash->success(__('The aboutpage has been deleted.'));
        } else {
            $this->Flash->error(__('The aboutpage could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
