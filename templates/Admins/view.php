<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Admin $admin
 */
?>


<?= $this->Html->charset() ?>



<aside class="column">
    <div class="side-nav">
        <h4 style = "padding-bottom: 15px;"class="heading"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Admins List'), ['action' => 'index'], ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link(__('Edit Details'), ['action' => 'edit',$admin->id], ['class' => 'btn btn-primary']) ?>
        <?= $this->Form->postLink(
            __('Delete'),
            ['action' => 'delete', $admin->id],
            ['confirm' => __('Are you sure you want to delete # {0}?', $admin->id), 'class' => 'btn btn-primary']
        ) ?>

    </div>
</aside>

    <div class="column-responsive column-80">
        <div class="admins view content" >
            <legend style = "padding-top: 20px;"><?= __('Admin Information') ?></legend>
            <table class="table">
                <tr>
                    <th><?= __('Name') ?></th>
                    <td ><?= h($admin->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td ><?= h($admin->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phone number') ?></th>
                    <td ><?= h($admin->phoneno) ?></td>
                </tr>
                <tr>
                    <th><?= __('Username') ?></th>
                    <td ><?= h($admin->username) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td  ><?= h($admin->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td  ><?= h($admin->modified) ?></td>
                </tr>
                <tr style="display:none">
                    <th><?= __('Id') ?></th>
                    <td ><?= $this->Number->format($admin->id) ?></td>
                </tr>

            </table>
            <div class="related">
                <h4><?= __('Related Services') ?></h4>
                <?php if (!empty($admin->services)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Cost') ?></th>
                            <th><?= __('Description') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($admin->services as $services) : ?>
                        <tr>
                            <td><?= h($services->id) ?></td>
                            <td><?= h($services->name) ?></td>
                            <td><?= h($services->cost) ?></td>
                            <td><?= h($services->description) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Services', 'action' => 'view', $services->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Services', 'action' => 'edit', $services->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Services', 'action' => 'delete', $services->id], ['confirm' => __('Are you sure you want to delete # {0}?', $services->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Appointments') ?></h4>
                <?php if (!empty($admin->appointments)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Start Time') ?></th>
                            <th><?= __('End Time') ?></th>
                            <th><?= __('Service Id') ?></th>
                            <th><?= __('Customer Id') ?></th>
                            <th><?= __('Admin Id') ?></th>
                            <th><?= __('Availability Id') ?></th>
                            <th><?= __('Note') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($admin->appointments as $appointments) : ?>
                        <tr>
                            <td><?= h($appointments->id) ?></td>
                            <td><?= h($appointments->start_time) ?></td>
                            <td><?= h($appointments->end_time) ?></td>
                            <td><?= h($appointments->service_id) ?></td>
                            <td><?= h($appointments->customer_id) ?></td>
                            <td><?= h($appointments->admin_id) ?></td>
                            <td><?= h($appointments->availability_id) ?></td>
                            <td><?= h($appointments->note) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Appointments', 'action' => 'view', $appointments->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Appointments', 'action' => 'edit', $appointments->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Appointments', 'action' => 'delete', $appointments->id], ['confirm' => __('Are you sure you want to delete # {0}?', $appointments->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Availabilities') ?></h4>
                <?php if (!empty($admin->availabilities)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Admin Id') ?></th>
                            <th><?= __('DayOfWeek') ?></th>
                            <th><?= __('Start Time') ?></th>
                            <th><?= __('End Time') ?></th>
                            <th><?= __('Duration') ?></th>
                            <th><?= __('BufferTime') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($admin->availabilities as $availabilities) : ?>
                        <tr>
                            <td><?= h($availabilities->id) ?></td>
                            <td><?= h($availabilities->admin_id) ?></td>
                            <td><?= h($availabilities->dayOfWeek) ?></td>
                            <td><?= h($availabilities->start_time) ?></td>
                            <td><?= h($availabilities->end_time) ?></td>
                            <td><?= h($availabilities->duration) ?></td>
                            <td><?= h($availabilities->bufferTime) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Availabilities', 'action' => 'view', $availabilities->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Availabilities', 'action' => 'edit', $availabilities->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Availabilities', 'action' => 'delete', $availabilities->id], ['confirm' => __('Are you sure you want to delete # {0}?', $availabilities->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

