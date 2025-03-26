<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\View\JsonView;
use Cake\Http\Response;
use DateInterval;
use DateTime;

/**
 * Appointments Controller
 *
 * @property \App\Model\Table\AppointmentsTable $Appointments
 * @method \App\Model\Entity\Appointment[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class AppointmentsController extends AppController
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
        $appointments = $this->Appointments->find()->contain(['Services', 'Customers', 'Availabilities']);

        $adminNames = [];
        foreach ($appointments as $appointment) {
            $adminId = $appointment->customer_admin;
            if (!isset($adminNames[$adminId])) {
                $adminNames[$adminId] = $this->getAdminName($adminId);
            }
        }

        $this->set(compact('appointments', 'adminNames'));
    }

    // return first name of the admin based on customer_admin attributes
    public function getAdminName($int){
        $adminName = $this->Appointments->Customers->find()
            ->select(['first_name'])
            ->where(['id' => $int])
            ->first();
        return $adminName['first_name'];
    }

    /**
     * View method
     *
     * @param string|null $id Appointment id.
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
        $appointment = $this->Appointments->get($id, [
            'contain' => ['Services', 'Customers', 'Availabilities'],
        ]);

        $adminNames = [];
        $adminId = $appointment->customer_admin;
        if (!isset($adminNames[$adminId])) {
            $adminNames[$adminId] = $this->getAdminName($adminId);
        }

        $this->set(compact('appointment', 'adminNames'));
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
        $appointment = $this->Appointments->newEmptyEntity();
        if ($this->request->is('post')) {
            $appointment = $this->Appointments->patchEntity($appointment, $this->request->getData());
            if ($this->Appointments->save($appointment)) {
                $this->Flash->success(__('The appointment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The appointment could not be saved. Please, try again.'));
        }
//        $services = $this->Appointments->Services->find('list', ['limit' => 200])->all();
        $services = $this->Appointments->Services->find()  // return service that is not archived with the service name
            ->where(['archived' => false])
            ->combine('id', function ($services) {
                return $services->name;
            })
            ->toArray();

        $customers = $this->Appointments->Customers->find() // return admin/staff with their first name and last name combined
            ->where(['role IN' => ['customer']])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

        $availabilities = $this->Appointments->Availabilities->find('list', ['limit' => 200])->all();

        $admins = $this->Appointments->Customers->find()
            ->where(['role IN' => ['admin', 'superadmin']])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

        $this->set(compact('appointment', 'services', 'customers', 'availabilities', 'admins'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Appointment id.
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
        $appointment = $this->Appointments->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $appointment = $this->Appointments->patchEntity($appointment, $this->request->getData());
            if ($this->Appointments->save($appointment)) {
                $this->Flash->success(__('The appointment has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The appointment could not be saved. Please, try again.'));
        }
//        $services = $this->Appointments->Services->find('list', ['limit' => 200])->all();

        $services = $this->Appointments->Services->find()  // return service that is not archived with the service name
        ->where(['archived' => false])
            ->combine('id', function ($services) {
                return $services->name;
            })
            ->toArray();

        $customers = $this->Appointments->Customers->find()
            ->where(['role IN' => ['customer']])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

//        $availabilities = $this->Appointments->Availabilities->find('list', ['limit' => 200])->all();

        $adminAvailability = $this->Appointments->Availabilities->find()
            ->where([
                'customer_id' => $appointment->customer_admin,
            ])
            ->toArray();

        $serviceObj = $this->Appointments->Services->find()
            ->where([
                'id' => $appointment->service_id,
                'archived' => false
            ])
            ->first();

        // create the first list of availability time slots before user input
        $availabilities = [];
        $availabilities[$appointment->start_time->format('Y-m-d H:i')] = $appointment->start_time->format('Y-m-d H:i');
        foreach ($adminAvailability as $availability) {
            $start = new DateTime($availability->start_time->format('Y-m-d H:i')); //availability start time
            $end = new DateTime($availability->end_time->format('Y-m-d H:i')); //availability end time

            $duration = $serviceObj->duration; // duration retrieved from the database
            $durationSeconds = strtotime($duration) - strtotime('TODAY');
            $durationMinutes = $durationSeconds / 60;
            $interval = new DateInterval('PT'.$durationMinutes.'M');

            while ($start < $end) {
                $appointStart = $start->format('Y-m-d H:i'); //appointment start time
                $appointEnd = clone $start;
                $appointEnd->add($interval);
                $appointEnd = $appointEnd->format('Y-m-d H:i'); //appointment end time

                $isAvailable = $this->Appointments->find()  // validation check, if there is no overlap appointments then return those values
                    ->where([
                        'customer_admin' => $appointment->customer_admin,
                        'OR' =>[
                            ['start_time >=' => $appointStart,'end_time <=' => $appointEnd],
                            ['start_time <=' => $appointStart,'end_time >=' => $appointEnd],
                            ['start_time <=' => $appointStart,'end_time >' => $appointStart, 'end_time <=' => $appointEnd],
                            ['start_time >=' => $appointStart,'start_time <' => $appointEnd,'end_time >=' => $appointEnd],
                        ],

                    ])
                    ->isEmpty();

                if ($isAvailable){
                    $availabilities[$appointStart] = $appointStart;
                }
                $start->add($interval);
            }
        }

        $admins = $this->Appointments->Customers->find()
            ->where(['role IN' => ['admin', 'superadmin']])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

        $this->set(compact('appointment', 'services', 'customers', 'availabilities', 'admins', 'adminAvailability'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Appointment id.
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
        $appointment = $this->Appointments->get($id);
        if ($this->Appointments->delete($appointment)) {
            $this->Flash->success(__('The appointment has been deleted.'));
        } else {
            $this->Flash->error(__('The appointment could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function appointmentCalendar()
    {
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();
        if ($user['role'] != 'admin'&& $user['role'] != 'superadmin') {
            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
        }
        $appointments = $this->Appointments->find()->contain(['Services', 'Customers', 'Availabilities']);

        $this->set(compact('appointments'));
    }

    public function viewClasses(): array
    {
        return [JsonView::class];
    }

    // find admin availabilities based on users input of service and staff/admin, this is the ajax responses
    public function findAdminAvailabilities() // function used by both admin side and customer side
    {
        $this->Authorization->skipAuthorization();
//        $user = $this->Authentication->getIdentity();
//        if ($user['role'] != 'admin'&& $user['role'] != 'superadmin') {
//            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
//        }
        $adminId = $this->request->getQuery('adminId'); // get admin/staff id through ajax query
        $serviceId = $this->request->getQuery('serviceId'); // get service id through ajax query

        if ($adminId && $serviceId){
            $adminAvailability = $this->Appointments->Availabilities->find()
                ->where([
                    'customer_id' => $adminId,
                ])
                ->toArray();
            $serviceObj = $this->Appointments->Services->find()
                ->where([
                    'id' => $serviceId,
                    'archived' => false
                ])
                ->first();
        }

        $responseData = [
            'adminAvailability' => $adminAvailability,
            'serviceObj' => $serviceObj
        ];

        $availableSlots = [];
        foreach ($adminAvailability as $availability) {
            $start = new DateTime($availability->start_time->format('Y-m-d H:i')); //availability start time
            $end = new DateTime($availability->end_time->format('Y-m-d H:i')); //availability end time

            $duration = $serviceObj->duration; // duration retrieved from the database
            $durationSeconds = strtotime($duration) - strtotime('TODAY');
            $durationMinutes = $durationSeconds / 60;
            $interval = new DateInterval('PT'.$durationMinutes.'M');

            while ($start < $end) {
                $appointStart = $start->format('Y-m-d H:i'); //appointment start time
                $appointEnd = clone $start;
                $appointEnd->add($interval);
                $appointEnd = $appointEnd->format('Y-m-d H:i'); //appointment end time

                $isAvailable = $this->Appointments->find()
                    ->where([
                        'customer_admin' => $adminId,
                        'OR' =>[
                            ['start_time >=' => $appointStart,'end_time <=' => $appointEnd],
                            ['start_time <=' => $appointStart,'end_time >=' => $appointEnd],
                            ['start_time <=' => $appointStart,'end_time >' => $appointStart, 'end_time <=' => $appointEnd],
                            ['start_time >=' => $appointStart,'start_time <' => $appointEnd,'end_time >=' => $appointEnd],
                        ],

                    ])
                    ->isEmpty();

                if ($isAvailable){
                    $availableSlots[] = $appointStart;
                }
                $start->add($interval);
            }
        }

        $responseData['availableSlots'] = $availableSlots;

        $response = new Response(['body' => json_encode($responseData)]);
        $response = $response->withType('application/json');
        return $response;
    }

    public function hiddenFormComplete()
    {
        $this->Authorization->skipAuthorization();
//        $user = $this->Authentication->getIdentity();
//        if ($user['role'] != 'admin'&& $user['role'] != 'superadmin') {
//            return $this->redirect(['controller' => 'Pages', 'action' => 'display']);
//        }
        $adminId = $this->request->getQuery('adminId');
        $serviceId = $this->request->getQuery('serviceId');
        $appStartTime = $this->request->getQuery('appStartTime');

        if ($adminId && $serviceId){
            $serviceObj = $this->Appointments->Services->find()
                ->where([
                    'id' => $serviceId,
                    'archived' => false
                ])
                ->first();

            $appStartTimeObj = new DateTime($appStartTime); // create DateTime object from timestamp
            $duration = $serviceObj->duration; // duration retrieved from the database
            $durationSeconds = strtotime($duration) - strtotime('TODAY');
            $durationMinutes = $durationSeconds / 60;
            $appEndTimeObj = clone $appStartTimeObj; // copy DateTime object
            $appEndTimeObj->add(new DateInterval('PT'.$durationMinutes.'M')); // add duration to create end time.

            $adminAvailability = $this->Appointments->Availabilities->find()
                ->select(['id'])
                ->where([
                    'customer_id' => $adminId,
                    'start_time <=' => $appStartTimeObj->format('Y-m-d H:i'),
                    'end_time >=' => $appEndTimeObj->format('Y-m-d H:i')
                ])
                ->first();
        }

        $responseData = [
            'availabilityId' => $adminAvailability,
            'endTime' => $appEndTimeObj->format('Y-m-d H:i')
        ];

        $response = new Response(['body' => json_encode($responseData)]);
        $response = $response->withType('application/json');
        return $response;
    }

    public function booking()
    {
        $this->viewBuilder()->setLayout('customerlayout');
        $this->Authorization->skipAuthorization();
        $appointment = $this->Appointments->newEmptyEntity();
        if ($this->request->is('post')) {
            $appointment = $this->Appointments->patchEntity($appointment, $this->request->getData());
            if ($this->Appointments->save($appointment)) {
                $this->Flash->success(__('The appointment has been saved.'));

                return $this->redirect(['controller' => 'Customers', 'action' => 'view']);
            }
            $this->Flash->error(__('The appointment could not be saved. Please, try again.'));
        }

        $services = $this->Appointments->Services->find()  // return service that is not archived with the service name
        ->where(['archived' => false])
            ->combine('id', function ($services) {
                return $services->name;
            })
            ->toArray();

        $id = $this->request->getAttribute('identity')->get('id');
        $customers = $this->Appointments->Customers->find()
            ->where(['id' => $id])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();


        $availabilities = $this->Appointments->Availabilities->find('list', ['limit' => 200])->all();

        $admins = $this->Appointments->Customers->find()
            ->where(['role IN' => ['admin', 'superadmin']])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

        $this->set(compact('appointment', 'services', 'customers', 'availabilities', 'admins'));
    }

    public function editbooking($id = null)
    {
        $this->viewBuilder()->setLayout('customerlayout');
        $this->Authorization->skipAuthorization();
        $appointment = $this->Appointments->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $appointment = $this->Appointments->patchEntity($appointment, $this->request->getData());
            if ($this->Appointments->save($appointment)) {
                $this->Flash->success(__('The appointment has been saved.'));

                return $this->redirect(['controller' => 'Customers', 'action' => 'view']);
            }
            $this->Flash->error(__('The appointment could not be saved. Please, try again.'));
        }

        $services = $this->Appointments->Services->find()  // return service that is not archived with the service name
        ->where(['archived' => false])
            ->combine('id', function ($services) {
                return $services->name;
            })
            ->toArray();

        $id = $this->request->getAttribute('identity')->get('id');
        $customers = $this->Appointments->Customers->find()
            ->where(['id' => $id])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

        $adminAvailability = $this->Appointments->Availabilities->find()
            ->where([
                'customer_id' => $appointment->customer_admin,
            ])
            ->toArray();

        $serviceObj = $this->Appointments->Services->find()
            ->where([
                'id' => $appointment->service_id,
                'archived' => false
            ])
            ->first();

        $availabilities = [];
        $availabilities[$appointment->start_time->format('Y-m-d H:i')] = $appointment->start_time->format('Y-m-d H:i');
        foreach ($adminAvailability as $availability) {
            $start = new DateTime($availability->start_time->format('Y-m-d H:i')); //availability start time
            $end = new DateTime($availability->end_time->format('Y-m-d H:i')); //availability end time

            $duration = $serviceObj->duration; // duration retrieved from the database
            $durationSeconds = strtotime($duration) - strtotime('TODAY');
            $durationMinutes = $durationSeconds / 60;
            $interval = new DateInterval('PT'.$durationMinutes.'M');

            while ($start < $end) {
                $appointStart = $start->format('Y-m-d H:i'); //appointment start time
                $appointEnd = clone $start;
                $appointEnd->add($interval);
                $appointEnd = $appointEnd->format('Y-m-d H:i'); //appointment end time

                $isAvailable = $this->Appointments->find()
                    ->where([
                        'customer_admin' => $appointment->customer_admin,
                        'OR' =>[
                            ['start_time >=' => $appointStart,'end_time <=' => $appointEnd],
                            ['start_time <=' => $appointStart,'end_time >=' => $appointEnd],
                            ['start_time <=' => $appointStart,'end_time >' => $appointStart, 'end_time <=' => $appointEnd],
                            ['start_time >=' => $appointStart,'start_time <' => $appointEnd,'end_time >=' => $appointEnd],
                        ],

                    ])
                    ->isEmpty();

                if ($isAvailable){
                    $availabilities[$appointStart] = $appointStart;
                }
                $start->add($interval);
            }
        }

        $admins = $this->Appointments->Customers->find()
            ->where(['role IN' => ['admin', 'superadmin']])
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

        $this->set(compact('appointment', 'services', 'customers', 'availabilities', 'admins', 'adminAvailability'));
    }


    //Don't delete this function, is for customer appointment view
    public function customerview($id = null)
    {
        $this->viewBuilder()->setLayout('customerlayout');
        $this->Authorization->skipAuthorization();
        $user = $this->Authentication->getIdentity();

        $appointment = $this->Appointments->get($id, [
            'contain' => ['Services', 'Customers', 'Availabilities'],
        ]);

        $adminNames = [];
        $adminId = $appointment->customer_admin;
        if (!isset($adminNames[$adminId])) {
            $adminNames[$adminId] = $this->getAdminName($adminId);
        }

        $this->set(compact('appointment', 'adminNames'));
    }


}
