<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Availability $availability
 */
?>
<!--<div class="row">-->
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Availability'), ['action' => 'edit', $availability->id], ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->postLink(__('Delete Availability'), ['action' => 'delete', $availability->id], ['confirm' => __('Are you sure you want to delete this?', $availability->id), 'class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('List Availabilities'), ['action' => 'index'], ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('New Availability'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="availabilities view content">
            <h3 style = "padding-top: 20px;"> Availability Details</h3>
            <table class="table">
<!--             fix this   -->
                <tr>
                    <th><?= __('Staff') ?></th>
                    <td><?= $availability->has('customer') ? $this->Html->link($availability->customer->first_name, ['controller' => 'Customers', 'action' => 'viewadmin', $availability->customer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Start Time') ?></th>
                    <td><?= h($availability->start_time) ?></td>
                </tr>
                <tr>
                    <th><?= __('End Time') ?></th>
                    <td><?= h($availability->end_time) ?></td>
                </tr>
<!--                <tr>-->
<!--                    <th>--><?php //= __('DayOfWeek') ?><!--</th>-->
<!--                    <td>--><?php //= $availability->dayOfWeek === null ? '' : $this->Number->format($availability->dayOfWeek) ?><!--</td>-->
<!--                </tr>-->
<!--                <tr>-->
<!--                    <th>--><?php //= __('Duration') ?><!--</th>-->
<!--                    <td>--><?php //= h(($availability->start_time->diff($availability->end_time))->format('%H:%I:%S')) ?><!--</td>-->
<!--                </tr>-->
<!--                <tr>-->
<!--                    <th>--><?php //= __('BufferTime') ?><!--</th>-->
<!--                    <td>--><?php //= $availability->bufferTime === null ? '' : $this->Number->format($availability->bufferTime) ?><!--</td>-->
<!--                </tr>-->
            </table>
            <div class="table">
                <h4><?= __('Related Appointments') ?></h4>
                <?php if (!empty($availability->appointments)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Start Time') ?></th>
                            <th><?= __('Service') ?></th>
<!--                            fix this -->
                            <th><?= __('Customer') ?></th>
                            <th><?= __('Availability') ?></th>
                            <th><?= __('Note') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($availability->appointments as $appointments) : ?>
                        <tr>
                            <td><?= h($appointments->id) ?></td>
                            <td><?= h($appointments->start_time) ?></td>
                            <td><?= h($appointments->service_id) ?></td>
                            <td><?= h($appointments->customer_id) ?></td>
                            <td><?= h($appointments->availability_id) ?></td>
                            <td><?= h($appointments->note) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Appointments', 'action' => 'view', $appointments->id], ['class' => 'btn btn-primary']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Appointments', 'action' => 'edit', $appointments->id], ['class' => 'btn btn-primary']) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Appointments', 'action' => 'delete', $appointments->id ],  ['confirm' => __('Are you sure you want to delete # {0}?', $appointments->id),'class' => 'btn btn-primary']) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<!--</div>-->
