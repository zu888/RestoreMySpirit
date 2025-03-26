<?php
declare(strict_types=1);

namespace App\Controller;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\I18n\FrozenTime;
use Cake\Mailer\Mailer;
use Cake\Utility\Security;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Cake\Routing\Router;

Stripe::setApiKey("sk_test_51N2BC2GSxpfprXSU3uItNq9RxF5RHh1aglZ4MYj8uHq3vEEDhk0pb6vBPdwEGMAWPVZ1blQT13w8WZ9AzBmhAfkQ00R2aEOKr3");

/**
 * Customers Controller
 *
 * @property \App\Model\Table\CustomersTable $Customers
 * @method \App\Model\Entity\Customer[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class CustomersController extends AppController
{
    /** Login the user.
     *
     * @return \App\Controller\Response|void|null
     */
    public function login()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $result = $this->Authentication->getResult();

        // If the user is logged in, send them away.
        if ($result->isValid()) {
            $user = $this->Authentication->getIdentity();
            $user = $result->getData();

            if ($user['role'] == 'customer') {
                $redirect = $this->request->getQuery('redirect', [
                    'controller' => 'Pages',
                    'action' => 'display',
                ]);

                return $this->redirect($redirect);
            } elseif ($user['role'] == 'admin' || $user['role'] == 'superadmin') {
                $this->Flash->error(__('If you are an admin, please use this admin login portal.'));
                $this->Authentication->logout();
                $redirect = $this->request->getQuery('redirect', [
                    'controller' => 'Customers',
                    'action' => 'adminlogin',
                ]);

                return $this->redirect($redirect);
            }
        }

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Find user by username
            $user = $this->Customers->find()->where(['username' => $data['username']])->first();

            // Check if the username exists
            if (!$user) {
                $this->Flash->error(__('Invalid username or password'));

                return;
            }

            // Check if the password is correct
            $passwordHasher = new DefaultPasswordHasher();
            if (!$passwordHasher->check($data['password'], $user->password)) {
                $this->Flash->error(__('Invalid username or password'));

                return;
            }

            // Set the authentication service
            $authenticationService = $this->Authentication->getService('customer');
            $authenticationService->getAuthentication()->setUsername($data['username']);
            $authenticationService->getAuthentication()->setPassword($data['password']);

            // Authenticate the user
            $result = $this->Authentication->authenticate('customer');

            if ($result->isValid()) {
                $redirect = $this->request->getQuery('redirect', [
                    'controller' => 'Pages',
                    'action' => 'display',
                ]);

                // Set the user identity
                $user = $result->getData();
                $this->Authentication->setIdentity($user, 'customer');

                // Redirect to customer homepage or show specific customer element
                return $this->redirect($redirect);
            } else {
                $this->Flash->error(__('Invalid username or password'));
            }
        }
    }

    /**
     * Logs out the currently authenticated user, if any.
     *
     * @return \Cake\Http\Response|null Redirects to the home page if the user was logged in, or null if not logged in.
     */
    public function logout()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $result = $this->Authentication->getResult();
        // regardless of POST or GET, redirect if user is logged in
        if ($result->isValid()) {
            $this->Authentication->logout();

            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if ($user['role'] != 'admin' && $user['role'] != 'superadmin') {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $this->viewBuilder()->setLayout('default');
        $customers = $this->Customers->find()
            ->where(['role' => 'customer'])
            ->toArray();
        $this->set(compact('customers'));
    }

    /**
     * View method
     *
     * @param string|null $id Customer id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $id = $this->request->getAttribute('identity')->get('id');
        $user = $this->Customers->get($id);
        $this->Authorization->authorize($user);
        $customer = $this->Customers->get($user->getIdentifier(), [
            'contain' => [
                'Appointments.Services',
            ],
        ]);

        $this->set(compact('customer'));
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
        $customer = $this->Customers->newEmptyEntity();
        if ($this->request->is('post')) {
            // Check if the honeypot field is empty
            if (!empty($this->request->getData('website'))) {
                // The honeypot field has a value, treat the submission as spam and ignore it
                $this->Flash->error(__('Your account could not be created. Please try again later.'));
                return;
            }
            $customer = $this->Customers->patchEntity($customer, $this->request->getData());
            $existingEmail = $this->Customers->exists(['email' => $customer->email]);
            $existingUsername = $this->Customers->exists(['username' => $customer->username]);
            if ($existingEmail) {
                $this->Flash->error(__('The email address is already taken.'));
            } elseif ($existingUsername) {
                $this->Flash->error(__('The username is already taken.'));
            } else {
                $customer->correspondence = boolval($this->request->getData('permission_to_email_you_promotional_material'));
                if ($this->Customers->save($customer)) {
                    $this->Flash->success(__('The customer has been saved.'));

                    $this->Authentication->setIdentity($customer, 'customer');

                    // Redirect to the main page
                    return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
                } else {
                    $this->Flash->error(__('The customer could not be saved. Please, try again.'));

                    return $this->redirect(['action' => 'add']);
                }
            }
        }
        $this->set(compact('customer'));
    }

    /**
     * @param $email
     * @return void
     * Checks if email exists already
     */
    public function checkEmail($email = null)
    {
        $exists = false;
        if ($email !== null) {
            $exists = $this->Customers->exists(['email' => $email]);
        }
        $this->set('exists', $exists);
        $this->viewBuilder()->setOption('serialize', ['exists']);
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['login','forgotpassword','resetpassword','adminlogin','add',PagesController::class . '::home']);



    }


    /**
     * Edit method
     *
     * @param string|null $id Customer id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $customer = $this->Customers->get($id, [
            'contain' => [],
        ]);
        $this->Authorization->authorize($customer);
        if ($this->request->is(['patch', 'post', 'put'])) {
            // retrieve the password entered by the user from the request data
            $password = $this->request->getData('Confirm_Password');
            // retrieve the hashed password from the database
            $customer = $this->Customers->get($id);
            $hashedPassword = $customer->getPassword();

            // use the check() method of DefaultPasswordHasher to compare the two passwords
            $passwordsMatch = (new DefaultPasswordHasher())->check($password, $hashedPassword);

            if ($passwordsMatch) {
                $customer->correspondence = boolval($this->request->getData('permission_to_email_you_promotional_material'));
                $customer = $this->Customers->patchEntity($customer, $this->request->getData());
                if ($this->Customers->save($customer)) {
                    $this->Flash->success(__('Your changes were saved.'));

                    return $this->redirect(['controller' => 'Customers' , 'action' => 'view']);
                }
                $this->Flash->error(__('Your changes could not be saved. Please, try again.'));
            } else {
                $this->Flash->error(__('Invalid password. Please try again.'));
            }
        }
        $this->set(compact('customer'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Customer id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->request->allowMethod(['post', 'delete']);
        $customer = $this->Customers->get($id);
        if ($this->Customers->delete($customer)) {
            $this->Authentication->logout();
            $this->Flash->success(__('The customer has been deleted.'));
        } else {
            $this->Flash->error(__('The customer could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Changes the password of the currently authenticated customer.
     *
     * @param int|null $id The ID of the customer whose password should be changed.
     * @return \Cake\Http\Response|null Redirects to the customer's profile page if the password is changed successfully, or null otherwise.
     */
    public function changepassword($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $id = $this->request->getAttribute('identity')->get('id');
        $customer = $this->Customers->get($id);

        if ($this->request->is(['post', 'put'])) {
            $oldPassword = $this->request->getData('Old_Password');
            $newPassword = $this->request->getData('New_Password');
            $confirmPassword = $this->request->getData('Confirm_New_Password');

            $hasher = new DefaultPasswordHasher();
            $passwordMatch = $hasher->check($oldPassword, $customer->password);

            if (!$passwordMatch) {
                $this->Flash->error(__('Incorrect old password.'));
            } elseif ($newPassword !== $confirmPassword) {
                $this->Flash->error(__('New passwords do not match.'));
            } else {
                $customer->password = $newPassword;
                if ($this->Customers->save($customer)) {
                    $this->Flash->success(__('Password changed successfully.'));

                    return $this->redirect(['controller' => 'Customers', 'action' => 'view']);
                } else {
                    $this->Flash->error(__('The password could not be changed. Please try again.'));
                }
            }
        }

        $this->set(compact('customer'));
    }

    //admin code start from here

    public function adminlist()
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) { // redirect the non admin user to home page
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $this->viewBuilder()->setLayout('default'); //set the admin panel layout
        $customers = $this->Customers->find() //get all admin and superadmin record
            ->where(['role IN' => ['admin', 'superadmin']])
            ->toArray();
        $this->set(compact('customers'));
    }

    public function addadmin()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default'); //set the admin panel layout
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $customer = $this->Customers->newEmptyEntity();
        if ($this->request->is('post')) {
            $customer = $this->Customers->patchEntity($customer, $this->request->getData());
            $existingEmail = $this->Customers->exists(['email' => $customer->email]);
            $existingUsername = $this->Customers->exists(['username' => $customer->username]);
            if ($existingEmail) {
                $this->Flash->error(__('The email address is already taken.'));
            } elseif ($existingUsername) {
                $this->Flash->error(__('The username is already taken.'));
            } else {
                if ($this->Customers->save($customer)) {
                    $this->Flash->success(__('The admin has been saved.'));

                    // Redirect to the main page
                    return $this->redirect(['controller' => 'Customers', 'action' => 'adminlist']);
                } else {
                    $this->Flash->error(__('The admin could not be saved. Please, try again.'));

                    return $this->redirect(['action' => 'addadmin']);
                }
            }
        }
        $this->set(compact('customer'));
    }

    public function editadmin($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default'); //set the admin panel layout
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }

        $customer = $this->Customers->get($id, [
            'contain' => [],
        ]);
        //$this->Authorization->authorize($customer);
        if ($this->request->is(['patch', 'post', 'put'])) {
            // retrieve the password entered by the user from the request data
            $password = $this->request->getData('Confirm_Password');
            // retrieve the hashed password from the database
            $customer = $this->Customers->get($id);
            $hashedPassword = $customer->getPassword();

            // use the check() method of DefaultPasswordHasher to compare the two passwords
            $passwordsMatch = (new DefaultPasswordHasher())->check($password, $hashedPassword);

            if ($passwordsMatch) {
                $customer = $this->Customers->patchEntity($customer, $this->request->getData());
                if ($this->Customers->save($customer)) {
                    $this->Flash->success(__('Your changes were saved.'));

                    return $this->redirect(['controller' => 'Customers' , 'action' => 'viewadmin', $customer->id]);
                }
                $this->Flash->error(__('Your changes could not be saved. Please, try again.'));
            } else {
                $this->Flash->error(__('Invalid password. Please try again.'));
            }
        }
        $this->set(compact('customer'));
    }

    public function admindelete($id = null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $this->request->allowMethod(['post', 'delete']);
        $customer = $this->Customers->get($id);
        $customer->role = 'archived';
        if ($this->Customers->save($customer)) {
            $this->Flash->success(__('Admin archived successfully.'));

            return $this->redirect(['controller' => 'Customers', 'action' => 'adminlist']);
        } else {
            $this->Flash->error(__('The admin could not be archived. Please try again.'));
            return $this->redirect(['controller' => 'Customers', 'action' => 'adminlist']);
        }
    }

    public function viewadmin($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default'); //set the admin panel layout
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $customer = $this->Customers->get($id, [
            'contain' => [],
        ]);
        $this->set(compact('customer'));
    }

    public function admincustomeredit($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default'); //set the admin panel layout
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
            $this->Authorization->authorize($customer);
        }

        $customer = $this->Customers->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $customer = $this->Customers->patchEntity($customer, $this->request->getData());
            if ($this->Customers->save($customer)) {
                $this->Flash->success(__('Your changes were saved.'));

                return $this->redirect(['controller' => 'Customers' , 'action' => 'index', $customer->id]);
            }
            $this->Flash->error(__('Your changes could not be saved. Please, try again.'));
        }

        $this->set(compact('customer'));
    }

    public function admincustomerview($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default'); //set the admin panel layout
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $customer = $this->Customers->get($id, [
            'contain' => [],
        ]);
        $this->set(compact('customer'));
    }

    public function adminresetpassword()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('default'); //set the admin panel layout
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $id = $this->request->getAttribute('identity')->get('id');
        $customer = $this->Customers->get($id);

        if ($this->request->is(['post', 'put'])) {
            $oldPassword = $this->request->getData('Old_Password');
            $newPassword = $this->request->getData('New_Password');
            $confirmPassword = $this->request->getData('Confirm_New_Password');

            $hasher = new DefaultPasswordHasher();
            $passwordMatch = $hasher->check($oldPassword, $customer->password);

            if (!$passwordMatch) {
                $this->Flash->error(__('Incorrect old password.'));
            } elseif ($newPassword !== $confirmPassword) {
                $this->Flash->error(__('New passwords do not match.'));
            } else {
                $customer->password = $newPassword;
                if ($this->Customers->save($customer)) {
                    $this->Flash->success(__('Password changed successfully.'));

                    return $this->redirect(['controller' => 'Customers', 'action' => 'view']);
                } else {
                    $this->Flash->error(__('The password could not be changed. Please try again.'));
                }
            }
        }

        $this->set(compact('customer'));
    }

    public function admincustomerarchive($id = null)
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if (($user['role'] != 'admin' && $user['role'] != 'superadmin')) {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $this->request->allowMethod(['post', 'delete']);
        $customer = $this->Customers->get($id);
        $customer->role = 'archived';
        if ($this->Customers->save($customer)) {
            $this->Flash->success(__('Customer archived successfully.'));

            return $this->redirect(['controller' => 'Customers', 'action' => 'index']);
        } else {
            $this->Flash->error(__('The customer could not be archived. Please try again.'));
            return $this->redirect(['controller' => 'Customers', 'action' => 'index']);
        }
    }

    public function adminlogin()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout'); //set to customer layout
        $this->set('title', 'Admins');
        $result = $this->Authentication->getResult();

        // If the user is logged in, send them away.
        if ($result->isValid()) {
            $user = $this->Authentication->getIdentity();
            $user = $result->getData();

            if ($user['role'] == 'customer') {
                $this->Flash->error(__('If you are a customer, please use this customer login portal.'));
                $this->Authentication->logout();
                $redirect = $this->request->getQuery('redirect', [
                    'controller' => 'Customers',
                    'action' => 'login',
                ]);

                return $this->redirect($redirect);
            } elseif ($user['role'] == 'admin' || $user['role'] == 'superadmin') {
                $redirect = $this->request->getQuery('redirect', [
                    'controller' => 'Appointments',
                    'action' => 'index',
                ]);

                return $this->redirect($redirect);
            }
        }

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Find user by username
            $user = $this->Customers->find()->where(['username' => $data['username']])->first();

            // Check if the username exists
            if (!$user) {
                $this->Flash->error(__('Invalid username or password'));

                return;
            }

            // Check if the password is correct
            $passwordHasher = new DefaultPasswordHasher();
            if (!$passwordHasher->check($data['password'], $user->password)) {
                $this->Flash->error(__('Invalid username or password'));

                return;
            }

            // Set the authentication service

            $authenticationService = $this->Authentication->getService('customer');
            $authenticationService->getAuthentication()->setUsername($data['username']);
            $authenticationService->getAuthentication()->setPassword($data['password']);

            // Authenticate the user
            $result = $this->Authentication->authenticate('customer');

            if ($result->isValid()) {
                $user = $result->getData();
                $this->Authentication->setIdentity($user, 'customer');

                if ($user['role'] == 'customer') {
                    $redirect = $this->request->getQuery('redirect', [
                        'controller' => 'Customers',
                        'action' => 'login',
                    ]);

                    return $this->redirect($redirect);
                } elseif ($user['role'] == 'admin' || $user['role'] == 'superadmin') {
                    $redirect = $this->request->getQuery('redirect', [
                        'controller' => 'Customers',
                        'action' => 'index',
                    ]);

                    return $this->redirect($redirect);
                }
            } else {
                $this->Flash->error(__('Invalid username or password'));
            }
        }
    }
    public function checkout($appointmentId)
    {
        $this->Authorization->skipAuthorization();
        $this->loadModel('Appointments');
        //Create a new Stripe Check out session
        $appointment = $this->Appointments->get($appointmentId, ['contain' => 'Services']);
        $service = $appointment->service;
        $servicename = $service->name;
        $serviceprice = $service->cost;
        $servicedescription = $service->description;
        $serviceimage =$service->image;
        $serviceImageURL = Router::url('/', true) . $serviceimage;




        $checkout_session=\Stripe\Checkout\Session::create([
        'payment_method_types'=>['card'],
        'line_items'=>[[
            'price_data'=>[
                'currency'=>'aud',
                'unit_amount'=>$serviceprice * 100,
                'product_data'=>[
                    'name'=>$servicename,
                    //'images'=>array($serviceImageURL),
                    'description'=>$servicedescription ,
                ],
            ],
            'quantity'=>1,
        ]],
        'mode'=>'payment',

        'success_url'=> Router::url(['controller' => 'Customers', 'action' => 'paymentSuccess', $appointmentId], true),
        'cancel_url'=>Router::url(['controller' => 'Customers', 'action' => 'paymentCancel', $appointmentId], true),
        ]);
        //Redirect the user to the Stripe Checkout page
        $this->redirect($checkout_session->url);
    }

    public function paymentSuccess($appointmentId)
    {
        $this->Authorization->skipAuthorization();
        $this->loadModel('Appointments');
        $appointment = $this->Appointments->get($appointmentId);
        $appointment->payment = true;
        if ($this->Appointments->save($appointment)) {
            // Payment status has been updated successfully
            $this->Flash->success(__('Payment has been made successfully.'));
            return $this->redirect(['action' => 'view']);
        } else {
            $this->Flash->error(__('Failed to update payment status.'));
            return $this->redirect(['action' => 'view', $appointment->customer_id]);
        }
    }

    public function paymentCancel($appointmentId)
    {
        $this->Authorization->skipAuthorization();
        $this->loadModel('Appointments');
        $appointment = $this->Appointments->get($appointmentId);
        $appointment->payment = false;
        if ($this->Appointments->save($appointment)) {
            // Payment status has been updated successfully
            $this->Flash->error(__('Payment has been canceled, you can make a payment by clicking the pay button'));
            return $this->redirect(['action' => 'view']);
        } else {
            $this->Flash->error(__('Failed to update payment status.'));
            return $this->redirect(['action' => 'view', $appointment->customer_id]);
        }
    }
    public function downloadTaxInvoice($appointmentId)
    {
        $this->Authorization->skipAuthorization();
        $this->loadModel('Appointments');

        $appointment = $this->Appointments->get($appointmentId, [
            'contain' => ['Services']
        ]);

        $customer = $this->Customers->get($this->getRequest()->getAttribute('identity')->getIdentifier());

        $html = $this->renderTaxInvoiceHtml($appointment, $customer);

        // Rest of the code to generate PDF
    }

    private function renderTaxInvoiceHtml($appointment, $customer)
    {
        $this->viewBuilder()->setLayout(null);
        $this->set(compact('appointment', 'customer'));
        return $this->render('/Customers/invoicepdf');
    }

    /**
     * Forget Password method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful email send, renders view otherwise.
     */
    public function forgotpassword() {
        $this->Authorization->skipAuthorization();
        if ($this->request->is('post')) {
            // Retrieve the user entity by provided email address
            $customer = $this->Customers->findByEmail($this->request->getData('email'))->first();
            if ($customer) {
                // Set nonce and expiry date
                $customer->nonce = Security::randomString(128);
                $customer->nonce_expiry = new FrozenTime('7 days');
                if ($this->Customers->save($customer)) {
                    // Now let's send the password reset email
                    $mailer = new Mailer('default');

                    // email basic config
                    $mailer
                        ->setEmailFormat('both')
                        ->setFrom('noreply@u23s1042.monash-ie.me')
                        ->setTo($customer->email)
                        ->setSubject('Reset your account password');

                    // select email template
                    $mailer
                        ->viewBuilder()
                        ->setTemplate('reset_password');

                    // transfer required view variables to email template
                    $mailer
                        ->setViewVars([
                            'first_name' => $customer->first_name,
                            'last_name' => $customer->last_name,
                            'nonce' => $customer->nonce,
                            'email' => $customer->email
                        ]);

                    //Send email
                    if (!$mailer->deliver()) {
                        // Just in case something goes wrong when sending emails
                        $this->Flash->error(__('We have encountered an issue when sending you emails. Please try again. '));
                        return $this->render();  // Skip the rest of the controller and render the view
                    }
                } else {
                    // Just in case something goes wrong when saving nonce and expiry
                    $this->Flash->error(__('We are having issue to reset your password. Please try again. '));
                    return $this->render();  // Skip the rest of the controller and render the view
                }
            }

            /*
             * **This is bit of a special design**
             * We don't tell the user if their account exists, or if the email has been sent,
             * because it may be used by someone with malicious intent. We only need to tell
             * the user that they'll get an email.
             */
            $this->Flash->success(__('Please check your inbox (or spam folder) for an email regarding how to reset your account password. '));
            return $this->redirect(['action' => 'login']);

        }
    }

    /**
     * Reset Password method
     *
     * @param string|null $nonce Reset password nonce
     * @return \Cake\Http\Response|null|void Redirects on successful password reset, renders view otherwise.
     */
    public function resetpassword($nonce = null) {
        $this->Authorization->skipAuthorization();
        $customer = $this->Customers->findByNonce($nonce)->first();

        // If nonce cannot find the user, or nonce is expired, prompt for re-reset password
        if (!$customer || $customer->nonce_expiry < FrozenTime::now()) {
            $this->Flash->error(__('Your link is invalid or expired. Please try again. '));
            return $this->redirect(['action' => 'forgotpassword']);
        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            // Used a different validation set in Model/Table file to ensure both fields are filled
            $customer = $this->Customers->patchEntity($customer, $this->request->getData(), ['validate' => 'default']);
            // Also clear the nonce-related fields on successful password resets
            $customer->nonce = null;
            $customer->nonce_expiry = null;

            if ($this->Customers->save($customer)) {
                $this->Flash->success(__('Your password has been successfully reset. Please login with new password. '));
                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error(__('The password cannot be reset. Please try again.'));
        }

        $this->set(compact('customer'));
    }

}
