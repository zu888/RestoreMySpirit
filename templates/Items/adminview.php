<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $services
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
            <?= $this->Html->link(__('Edit Product'), ['action' => 'edit', $service->id], ['class' => 'btn btn-primary']) ?>
            <!--            --><?php //= $this->Form->postLink(__('Delete Service'), ['action' => 'delete', $service->id], ['confirm' => __('Are you sure you want to delete # {0}?', $service->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Products'), ['action' => '/index'], ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('New Product'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
        </div>
    </aside>
