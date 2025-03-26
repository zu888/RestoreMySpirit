<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Service $service
 */

echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block'=>true]);
echo $this->Html->script('/js/demo/datatables-demo.js', ['block'=>true]);
?>

<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 style = "padding-bottom: 15px;" class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Service'), ['action' => 'edit', $service->id], ['class' => 'btn btn-primary']) ?>
<!--            --><?php //= $this->Form->postLink(__('Delete Service'), ['action' => 'delete', $service->id], ['confirm' => __('Are you sure you want to delete # {0}?', $service->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Services'), ['action' => '/index'], ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('New Service'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="services view content">
            <legend style = "padding-top: 20px;"><?= __('Service Information') ?></legend>
            <table class="table">
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($service->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($service->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cost') ?></th>
                    <td><?= $this->Number->format($service->cost) ?></td>
                </tr>
                <tr>
                    <th><?= __('Description') ?></th>
                    <td><?= h($service->description) ?></td>
                </tr>
                <tr>
                    <th><?= __('Duration') ?></th>
                    <td><?= date('H:i', strtotime($service->duration)).'h' ?></td>
                </tr>
                <tr>
                    <th><?= __('Image') ?></th>
                    <td>
                        <?= $this->Html->image('../' .$service->image, [
                            'alt' => $service->name,
                            'style' => 'max-width: 100px; max-height: 100px;'
                        ]) ?>
                    </td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Appointments') ?></h4>
                <?php if (!empty($service->appointments)) : ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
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
                            <?php foreach ($service->appointments as $appointments) : ?>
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
        </div>
    </div>
</div>

