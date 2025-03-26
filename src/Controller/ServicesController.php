<?php
declare(strict_types=1);


namespace App\Controller;

use Cake\Utility\Text;
use Cake\Filesystem\File;


/**
 * Services Controller
 *
 * @property \App\Model\Table\ServicesTable $Services
 * @method \App\Model\Entity\Service[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class ServicesController extends AppController
{
    /** Initialise method
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->Authentication->addUnauthenticatedActions(['customerIndex', 'customerView']);
    }

    /**
     * Admin Index method
     *
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->Authorization->skipAuthorization();
        $services = $this->paginate($this->Services);


        $this->set(compact('services'));
    }

    /**
     * Customer index method
     *
     * @return void
     */
    public function customerIndex()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('services_layout');
        $services = $this->paginate($this->Services);


        $this->set(compact('services'));
    }

    /**
     * Customer View method
     *
     * @param string|null $id Service id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function customerView($id = null, $name = null)
    {
        $this->Authorization->skipAuthorization();

        $this->viewBuilder()->setLayout('services_layout');

        $selectedService = $this->Services->get($id, [
            'contain' => [],
        ]);

        $services = $this->Services->find('all', [
            'conditions' => [
                'Services.id !=' => $id
            ]
        ]);

        $this->set(compact('selectedService', 'services'));
    }
    /**
     * Admin View method
     *
     * @param $id
     * @return void
     */
    public function view($id = null)
    {
        $this->Authorization->skipAuthorization();

        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }

        $service = $this->Services->get($id, [
            'contain' => ['Admins', 'Appointments'],
        ]);

        $this->set(compact('service'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->Authorization->skipAuthorization();

        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }

        $service = $this->Services->newEmptyEntity();
        if ($this->request->is('post')) {
            $service = $this->Services->patchEntity($service, $this->request->getData());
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
                        $this->Flash->error(__('The' . $dir . ' dir does not exist. Please, try again.'));
                    }
                }
                $newPath = '/uploads/' . $imagename;
                $attachment->moveTo($targetPath);
                $service->image = $newPath;
            }

            if ($this->Services->save($service)) {
                $this->Flash->success(__('The service has been saved.'));
                return $this->redirect(['action' => '/index']);
            }
            $this->Flash->error(__('The service could not be saved. Please, try again.'));
        }
        $this->set(compact('service'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Service id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->Authorization->skipAuthorization();

        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $service = $this->Services->get($id);
        if ($this->request->is(['post', 'put', 'patch'])) {
            $service = $this->Services->patchEntity($service, $this->request->getData());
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
                        $this->Flash->error(__('The' . $dir . ' dir does not exist. Please, try again.'));
                    }
                }
                $newPath = '/uploads/' . $imagename;
                $attachment->moveTo($targetPath);
                $service->image = $newPath;
            }

            if ($this->Services->save($service)) {
                $this->Flash->success(__('The service has been updated.'));
                return $this->redirect(['action' => '/index']);
            }
            $this->Flash->error(__('The service could not be updated. Please, try again.'));
        }
        $this->set(compact('service'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Service id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $service = $this->Services->get($id);
        if ($this->Services->delete($service)) {
            $this->Flash->success(__('The service has been deleted.'));
        } else {
            $this->Flash->error(__('The service could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /** Archive service */
    public function archive($id=null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }

        $this->request->allowMethod(['post', 'delete']);
        $service = $this->Services->get($id);
        $service->archived = true;

        if ($this->Services->save($service)) {
            $this->Flash->success(__('Service archived successfully.'));

            return $this->redirect(['controller' => 'Services', 'action' => '/index']);
        } else {
            $this->Flash->error(__('The service could not be archived. Please try again.'));
            return $this->redirect(['controller' => 'Services', 'action' => '/index']);
        }
    }
}
