<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\CustomersTable;
use Cake\Database\Expression\QueryExpression;
use Cake\Database\Query;
use DateTime;
use DateTimeZone;

/**
 * Messages Controller
 *
 * @property \App\Model\Table\MessagesTable $Messages
 * @method \App\Model\Entity\Message[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class MessagesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $customersTable = $this->Messages->Customers;

        $customers = $customersTable->find()
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            });

        $this->set(compact('customers'));

        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');

        // Get the search query from the request
        $search = $this->request->getQuery('search');

        // Modify the query to include a search condition if a query is present
        $query = $this->Messages->find();
        if (!empty($search)) {
            $query->contain(['Senders', 'Recipients'])
                ->where([
                    'OR' => [
                        'Senders.first_name LIKE' => '%' . $search . '%',
                        'Senders.last_name LIKE' => '%' . $search . '%',
                        'Recipients.first_name LIKE' => '%' . $search . '%',
                        'Recipients.last_name LIKE' => '%' . $search . '%',
                        'CONCAT(Senders.first_name, " ", Senders.last_name) LIKE' => '%' . $search . '%',
                        'CONCAT(Recipients.first_name, " ", Recipients.last_name) LIKE' => '%' . $search . '%'
                    ]
                ]);
        }
        $query->orderDesc('sent');

        $messages = $this->paginate($query);

        $this->set(compact('messages', 'search'));
    }



    /**
     * Marks the message unread
     *
     * @param $id
     * @return \Cake\Http\Response|null
     */
    public function markUnread($id)
    {
        $this->Authorization->skipAuthorization();
        $message = $this->Messages->get($id);
        $message->unread = true;
        $this->Messages->save($message);
        $this->Flash->success(__('The message has been marked as unread.'));
        return $this->redirect(['action' => 'index']);
    }


    /**
     * View method
     *
     * @param string|null $id Message id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');

        $message = $this->Messages->get($id);

        $customersTable = $this->Messages->Customers;
        $customers = $customersTable->find()
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

        $this->set(compact('customers'));


        $previousMessages = $this->Messages->find()
            ->where([
                'threadnumber' => $message->threadnumber,
                'threadid <' => $message->threadid
            ])
            ->order(['threadid' => 'ASC'])
            ->all();

        // Check if the identity of the logged-in user is the same as the recipient of the message
        $recipientId = $message->recipientId;
        $loggedInUserId = $this->request->getAttribute('identity')->id;
        if ($recipientId == $loggedInUserId) {
            // Update the unread attribute of the message to false
            $message->unread = false;
            $this->Messages->save($message);
        }

        $this->set(compact('message', 'previousMessages'));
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
        $customersTable = $this->Messages->Customers;

        $customers = $customersTable->find()
            ->where(['role IN' => ['customer']])
            ->orderAsc('last_name')
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

        $this->set(compact('customers'));

        $message = $this->Messages->newEmptyEntity();
        if ($this->request->is('post')) {
            $message = $this->Messages->patchEntity($message, $this->request->getData());

            // Check if the identity's role attribute is 'customer'
            if ($this->request->getAttribute('identity')->get('role') === 'customer') {
                $utc_time = new DateTime('now', new DateTimeZone('UTC'));
                $melbourne_time = $utc_time->setTimezone(new DateTimeZone('Australia/Melbourne'));
                $message->sent = $melbourne_time->format('Y-m-d H:i:s');//sets time to current time in Melbourne
                $message->senderId = $this->request->getAttribute('identity')->get('id');//sets senderId to user
                $message->recipientId = 1;//sets recipient to 1 (admin account)
                $message->unread = true;
            }
            // Check if the identity's role attribute is 'admin' or 'superadmin'
            elseif (in_array($this->request->getAttribute('identity')->get('role'), ['admin', 'superadmin'])) {
                $utc_time = new DateTime('now', new DateTimeZone('UTC'));
                $melbourne_time = $utc_time->setTimezone(new DateTimeZone('Australia/Melbourne'));
                $message->sent = $melbourne_time->format('Y-m-d H:i:s');//sets time to current time in Melbourne
                $message->senderId = $this->request->getAttribute('identity')->get('id');//sets senderId to user
                $message->recipientId = $this->request->getData('recipient_id');//sets recipient to chosen recipient
                $message->unread = true;
            }
            // Set the threadnumber to one higher than the highest current thread number
            $highestThreadNumber = $this->Messages->find()
                ->select(['threadnumber'])
                ->orderDesc('threadnumber')
                ->first();
            $threadNumber = $highestThreadNumber ? $highestThreadNumber->threadnumber + 1 : 1;
            $message->threadnumber = $threadNumber;

            // Set the threadid to 1
            $message->threadid = 1;

            // Try to save the message
            if ($this->Messages->save($message)) {
                $this->Flash->success(__('The message has been saved.'));
                return $this->redirect(['action' => 'index']);
            } else {
                // Flash an error message and redirect the user to the same page with the form pre-filled with the submitted data
                $this->Flash->error(__('The message could not be saved. Please, try again.'));
                $this->set(compact('message'));
            }
        }

        $this->set(compact('message'));
    }


    /**
     * Reply method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function reply()
    {
        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $customersTable = $this->Messages->Customers;

        $customers = $customersTable->find()
            ->where(['role IN' => ['customer']])
            ->orderAsc('last_name')
            ->combine('id', function ($customer) {
                return $customer->first_name . ' ' . $customer->last_name;
            })
            ->toArray();

        $this->set(compact('customers'));



        $message = $this->Messages->newEmptyEntity();
        // Get the replyToId from the URL parameters
        $replyToId = $this->request->getQuery('replyingTo');

        // Find the message being replied to
        $replyToMessage = $this->Messages->get($replyToId);

        // Set the subject of the new message with "Re:" prefix and previous message's subject (if not already present)
        $replyPrefix = 'Re: ';
        $originalTitle = $replyToMessage->title;
        if (strpos($originalTitle, $replyPrefix) !== 0) {
            $message->title = $replyPrefix . $originalTitle;
        } else {
            $message->title = $originalTitle;
        }

        if ($this->request->is('post')) {
            $message = $this->Messages->patchEntity($message, $this->request->getData());

            // Check if the identity's role attribute is 'customer'
            if ($this->request->getAttribute('identity')->get('role') === 'customer') {
                $utc_time = new DateTime('now', new DateTimeZone('UTC'));
                $melbourne_time = $utc_time->setTimezone(new DateTimeZone('Australia/Melbourne'));
                $message->sent = $melbourne_time->format('Y-m-d H:i:s'); // sets time to current time in Melbourne
                $message->senderId = $this->request->getAttribute('identity')->get('id'); // sets senderId to user

                // Set the recipientId based on the message being replied to
                if ($replyToMessage->senderId === $this->request->getAttribute('identity')->get('id')) {
                    // If replying to a message they sent, send to the recipient of the previous message
                    $message->recipientId = $replyToMessage->recipientId;
                } else {
                    // Otherwise, send to the sender of the previous message
                    $message->recipientId = $replyToMessage->senderId;
                }

                $message->unread = true;
            }

            // Check if the identity's role attribute is 'admin' or 'superadmin'
            elseif (in_array($this->request->getAttribute('identity')->get('role'), ['admin', 'superadmin'])) {
                $utc_time = new DateTime('now', new DateTimeZone('UTC'));
                $melbourne_time = $utc_time->setTimezone(new DateTimeZone('Australia/Melbourne'));
                $message->sent = $melbourne_time->format('Y-m-d H:i:s'); // sets time to current time in Melbourne
                $message->senderId = $this->request->getAttribute('identity')->get('id'); // sets senderId to user

                // Set the recipientId based on the message being replied to
                if ($replyToMessage->senderId === $this->request->getAttribute('identity')->get('id') || in_array($replyToMessage->senderId, ['admin', 'superadmin'])) {
                    // If replying to their own message or to another admin/superadmin, send to the recipient of the previous message
                    $message->recipientId = $replyToMessage->recipientId;
                } else {
                    // Otherwise, send to the sender of the previous message
                    $message->recipientId = $replyToMessage->senderId;
                }

                $message->unread = true;
            }

            // Find the highest threadid for the given threadnumber
            $highestThreadId = $this->Messages->find()
                ->select(['threadid'])
                ->where(['threadnumber' => $replyToMessage->threadnumber])
                ->orderDesc('threadid')
                ->first();

            // Set the threadnumber to the same as the message being replied to
            $message->threadnumber = $replyToMessage->threadnumber;

            // Set the threadid to one higher than the highest threadid
            $message->threadid = $highestThreadId ? $highestThreadId->threadid + 1 : 1;



            // Try to save the message
            if ($this->Messages->save($message)) {
                $this->Flash->success(__('The message has been saved.'));
                return $this->redirect(['action' => 'index']);
            } else {
                // Flash an error message and redirect the user to the same page with the form pre-filled with the submitted data
                $this->Flash->error(__('The message could not be saved. Please, try again.'));
                $this->set(compact('message'));
            }
        }


        $this->set(compact('message'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Message id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {

        $this->Authorization->skipAuthorization();
        $this->viewBuilder()->setLayout('customerlayout');
        $message = $this->Messages->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $message = $this->Messages->patchEntity($message, $this->request->getData());
            if ($this->Messages->save($message)) {
                $this->Flash->success(__('The message has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The message could not be saved. Please, try again.'));
        }
        $this->set(compact('message'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Message id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {

        $this->Authorization->skipAuthorization();
        $this->request->allowMethod(['post', 'delete']);
        $message = $this->Messages->get($id);
        if ($this->Messages->delete($message)) {
            $this->Flash->success(__('The message has been deleted.'));
        } else {
            $this->Flash->error(__('The message could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }




}
