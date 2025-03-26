<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 */
?>

    <aside class="column">
        <div class="side-nav">
            <h4 style = "padding-bottom: 15px;"class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Enquiries'), ['action' => 'index'], ['class' => 'btn btn-primary'] ) ?>
            <?= $this->Form->postLink(__('Delete Enquiry'), ['action' => 'delete', $enquiry->id], ['confirm' => __('Are you sure you want to delete this enquiry?', $enquiry->id), 'class' => 'btn btn-primary']) ?>
        </div>
    </aside>

    <div class="column-responsive column-80">
        <div class="enquiries view content">
            <legend style = "padding-top: 20px;"><?= __('Enquiry Details') ?></legend>
            <table class="table">
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($enquiry->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($enquiry->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Question') ?></th>
                    <td><?= $this->Text->autoParagraph(h($enquiry->question)); ?></td>
                </tr>
            </table>

        </div>
    </div>
</div>
