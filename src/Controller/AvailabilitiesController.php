<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\View\JsonView;
/**
 * Availabilities Controller
 *
 * @property \App\Model\Table\AvailabilitiesTable $Availabilities
 * @method \App\Model\Entity\Availability[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class AvailabilitiesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if ($user['role'] != 'admin'&& $user['role'] != 'superadmin') {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $availabilities = $this->Availabilities->find()->contain(['Customers']);

        $this->set(compact('availabilities'));
    }

    /**
     * View method
     *
     * @param string|null $id Availability id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if ($user['role'] != 'admin'&& $user['role'] != 'superadmin') {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $availability = $this->Availabilities->get($id, [
            'contain' => ['Customers', 'Appointments'],
        ]);

        $this->set(compact('availability'));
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
        if ($user['role'] != 'admin'&& $user['role'] != 'superadmin') {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $availability = $this->Availabilities->newEmptyEntity();
        if ($this->request->is('post')) {
            $availability = $this->Availabilities->patchEntity($availability, $this->request->getData());
            if ($this->Availabilities->save($availability)) {
                $this->Flash->success(__('The availability has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The availability could not be saved. Please, try again.'));
        }
//        $customers = $this->Availabilities->Customers->find('list', ['limit' => 200])->all();
        $customers = $this->Availabilities->Customers->find()
            ->where(['role IN' => ['admin', 'superadmin']])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();
        $this->set(compact('availability', 'customers'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Availability id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if ($user['role'] != 'admin'&& $user['role'] != 'superadmin') {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $availability = $this->Availabilities->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $availability = $this->Availabilities->patchEntity($availability, $this->request->getData());
            if ($this->Availabilities->save($availability)) {
                $this->Flash->success(__('The availability has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The availability could not be saved. Please, try again.'));
        }
//        $customers = $this->Availabilities->Customers->find('list', ['limit' => 200])->all();
        $customers = $this->Availabilities->Customers->find()
            ->where(['role IN' => ['admin', 'superadmin']])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();
        $this->set(compact('availability', 'customers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Availability id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if ($user['role'] != 'admin'&& $user['role'] != 'superadmin') {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $this->request->allowMethod(['post', 'delete']);
        $availability = $this->Availabilities->get($id);
        if ($this->Availabilities->delete($availability)) {
            $this->Flash->success(__('The availability has been deleted.'));
        } else {
            $this->Flash->error(__('The availability could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function availabilityCalendar()
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if ($user['role'] != 'admin'&& $user['role'] != 'superadmin') {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $availabilities = $this->Availabilities->find()->contain(['Customers']);

        $this->set(compact('availabilities'));
    }

    public function viewClasses(): array
    {
        return [JsonView::class];
    }

}
