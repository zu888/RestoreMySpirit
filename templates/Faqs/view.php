<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Faq $faq
 */
?>

    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Faq'), ['action' => 'edit', $faq->id], ['class' => 'btn btn-primary']) ?>
            <?= $this->Form->postLink(__('Delete Faq'), ['action' => 'delete', $faq->id], ['confirm' => __('Are you sure you want to delete # {0}?', $faq->id), 'class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('List Faqs'), ['action' => 'adminindex'], ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('New Faq'), ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="faqs view content">
            <legend style = "padding-top: 20px;"><?= __('FAQ') ?></legend>
            <table class="table">
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($faq->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Question') ?></th>
                    <td><?= $this->Text->autoParagraph(h($faq->question)); ?></td>
                </tr>
                <tr>
                    <th><?= __('Answer') ?></th>
                    <td><?= $this->Text->autoParagraph(h($faq->answer)); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
