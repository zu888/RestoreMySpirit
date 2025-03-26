<?php
declare(strict_types=1);

namespace App\Controller;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use App\Controller\AppController;
use Cake\Event\EventInterface;
use App\Model\Table\CustomersTable;
use App\Model\Table\AdminsTable;

/**
 * Admins Controller
 *
 * @property \App\Model\Table\CustomersTable $Customers
 * @property \App\Model\Table\AdminsTable $Admins
 * @method \App\Model\Entity\Admin[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class AdminsController extends AppController
{
    /**
     * Index method
     *
     * @return \App\Controller\Response|void|null Renders view
     */

// this controller is not used
    public function initialize(): void
    {
        parent::initialize();

    }



    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['login','add',PagesController::class . '::home']);
    }

//testing
    /*public function login()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('admin_login');

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $username = $data['username'];
            $password = $data['password'];

            $user = $this->Admins->find()->where(['username' => $username])->first();

            if ($user) {
                $this->Flash->success(__('You are one of the users.'));
                $passwordHasher = new DefaultPasswordHasher();
                if ($passwordHasher->check($password, $user->get('password'))){
                    $this->Flash->success(__(you also got a correct password!'));
                    $redirect = $this->request->getQuery('redirect', [
                        'controller' => 'admins',
                        'action' => 'index',
                    ]);
                    return $this->redirect($redirect);
                }
                else{
                    $this->Flash->error(__( you need to try that again.'));
                }

            } else {
                $this->Flash->error(__('You are not one of the users.'));
            }


        }



    }*/
    public function customerlist(){
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default');
        $customers = $this->paginate($this->Customers);

        $this->set(compact('customers'));
    }


    public function index()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default');
        $admins = $this->paginate($this->Admins);

        $this->set(compact('admins'));
    }


    /**
     * View method
     *
     * @param string|null $id Admin id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default');
        $admin = $this->Admins->get($id, [
            'contain' => [],
        ]);
        $this->set(compact('admin'));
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
        $admin = $this->Admins->newEmptyEntity();
        if ($this->request->is('post')) {
            $admin = $this->Admins->patchEntity($admin, $this->request->getData());
            $existingEmail = $this->Admins->exists(['email' => $admin->email]);
            $existingUsername = $this->Admins->exists(['username' => $admin->username]);
            if ($existingEmail) {
                $this->Flash->error(__('The email address is already taken.'));
            } elseif ($existingUsername) {
                $this->Flash->error(__('The username is already taken.'));
            } else {
                if ($this->Admins->save($admin)) {
                    $this->Flash->success(__('The admin has been saved.'));
                    $this->Authentication->setIdentity($admin, 'admin');
                    return $this->redirect(['action' => 'index']);
                } else {
                    $this->Flash->error(__('The admin could not be saved. Please, try again.'));
                    return $this->redirect(['action' => 'add']);
                }

            }
        }
        $this->set(compact('admin'));
    }


    /**
     * Edit method
     *
     * @param string|null $id Admin id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default');
        $admin = $this->Admins->get($id, [
            'contain' => [],
        ]);
       // $this->Authorization->authorize($admin);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $password = $this->request->getData('Confirm_Password'); // retrieve the password entered by the user from the request data
            $admin = $this->Admins->get($id);
            $hashedPassword = $admin->getPassword();

            $passwordsMatch = (new DefaultPasswordHasher())->check($password, $hashedPassword); // use the check() method of DefaultPasswordHasher to compare the two passwords
            if ($passwordsMatch) {
                $admin = $this->Admins->patchEntity($admin, $this->request->getData());
                if ($this->Admins->save($admin)) {
                    $this->Flash->success(__('Your changes were saved.'));
                    return $this->redirect(['controller' => 'Admins', 'action' => 'view']);
                }
                $this->Flash->error(__('Your changes could not be saved. Please, try again.'));
            } else {
                $this->Flash->error(__('Invalid password. Please try again.'));
            }
        }
        $this->set(compact('admin'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Admin id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->request->allowMethod(['post', 'delete']);
        $admin = $this->Admins->get($id);
        if ($this->Admins->delete($admin)) {
            $this->Flash->success(__('The admin has been deleted.'));
        } else {
            $this->Flash->error(__('The admin could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }


}




