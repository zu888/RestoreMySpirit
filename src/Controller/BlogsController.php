<?php

declare(strict_types=1);

namespace App\Controller;



/**
 * Blogs Controller
 *
 * @property \App\Model\Table\BlogsTable $Blogs
 * @method \App\Model\Entity\Blog[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class BlogsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $blogs = $this->paginate($this->Blogs);

        $this->set(compact('blogs'));
    }

    /**
     * View method
     *
     * @param string|null $id Blog id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $previous = $this->Blogs->find()
            ->where(['id <' => $id])
            ->order(['id' => 'DESC'])
            ->first();
        $this->set('previous', $previous);
        $next = $this->Blogs->find()
            ->where(['id >' => $id])
            ->order(['id' => 'ASC'])
            ->first();
        $this->set('next', $next);
        if ($previous) {
            $previousSummary = substr($previous->title, 0, 50);
            if (strlen($previous->title) > 50) {
                $previousSummary .= '...';
            }
            $this->set('previousSummary', $previousSummary);
        }

        if ($next) {
            $nextSummary = substr($next->title, 0, 50);
            if (strlen($next->title) > 50) {
                $nextSummary .= '...';
            }
            $this->set('nextSummary', $nextSummary);
        }

        $blog = $this->Blogs->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('blog'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $user = $this->Authentication->getIdentity();

        if ($user['role'] === 'admin' || $user['role'] === 'superadmin') {
            $blog = $this->Blogs->newEmptyEntity();
            if ($this->request->is('post')) {
                $blog = $this->Blogs->patchEntity($blog, $this->request->getData());
                $blog->published = date('Y-m-d'); // Set the 'published' field to today's date
                if ($this->Blogs->save($blog)) {
                    $this->Flash->success(__('The blog has been saved.'));

                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('The blog could not be saved. Please, try again.'));
            }
            $this->set(compact('blog'));
        }

    }

    /**
     * Edit method
     *
     * @param string|null $id Blog id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $blog = $this->Blogs->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $blog->title = $data['title'];
            $blog->body = $data['body'];
            if ($this->Blogs->save($blog)) {
                $this->Flash->success(__('The blog has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The blog could not be saved. Please, try again.'));
        }
        $this->set(compact('blog'));
    }


    /**
     * Delete method
     *
     * @param string|null $id Blog id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if ($user['role'] === 'admin' || $user['role'] === 'superadmin') {
            $this->request->allowMethod(['post', 'delete']);
            $blog = $this->Blogs->get($id);
            if ($this->Blogs->delete($blog)) {
                $this->Flash->success(__('The blog has been deleted.'));
            } else {
                $this->Flash->error(__('The blog could not be deleted. Please, try again.'));
            }
        }

        return $this->redirect(['action' => 'index']);
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['view','index',PagesController::class . '::home']);
    }
}
