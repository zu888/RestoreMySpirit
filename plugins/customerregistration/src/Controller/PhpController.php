<?php
declare(strict_types=1);

namespace customerregistration\Controller;

use App\Controller\AppController;

/**
 * Php Controller
 *
 * @method \customerregistration\Model\Entity\Php[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class PhpController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $php = $this->paginate($this->Php);

        $this->set(compact('php'));
    }

    /**
     * View method
     *
     * @param string|null $id Php id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $php = $this->Php->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('php'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $php = $this->Php->newEmptyEntity();
        if ($this->request->is('post')) {
            $php = $this->Php->patchEntity($php, $this->request->getData());
            if ($this->Php->save($php)) {
                $this->Flash->success(__('The php has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The php could not be saved. Please, try again.'));
        }
        $this->set(compact('php'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Php id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $php = $this->Php->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $php = $this->Php->patchEntity($php, $this->request->getData());
            if ($this->Php->save($php)) {
                $this->Flash->success(__('The php has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The php could not be saved. Please, try again.'));
        }
        $this->set(compact('php'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Php id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $php = $this->Php->get($id);
        if ($this->Php->delete($php)) {
            $this->Flash->success(__('The php has been deleted.'));
        } else {
            $this->Flash->error(__('The php could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
