<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Faq> $faqs
 */

echo $this->Html->css('/vendor/datatables/dataTables.bootstrap4.min.css', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/jquery.dataTables.min.js', ['block'=>true]);
echo $this->Html->script('/vendor/datatables/dataTables.bootstrap4.min.js', ['block'=>true]);
echo $this->Html->script('/js/demo/datatables-demo.js', ['block'=>true]);

?>
<div class="faqs index content">
    <h3><?= __('HomePage') ?></h3>
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th><?= h('Id') ?></th>
                    <th><?= h('page_title') ?></th>
                    <th><?= h('First Img') ?></th>
                    <th><?= h('Second Img') ?></th>
                    <th><?= h('Second Text') ?></th>
                    <th data-sortable="false" class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($homepage as $item): ?>
                <tr>
                    <td><?= $this->Number->format($item->id) ?></td>
                    <td><?= $item->page_title ?></td>
                    <td><?= $this->Html->image('/assets/img/homepage/'.$item->firstimg,['style'=>'width:100px;']) ?></td>
                    <td><?= $this->Html->image('/assets/img/homepage/'.$item->secondimg,['style'=>'width:100px;']) ?></td>
                    <td><?= $item->secondtext ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $item->id]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
