<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Item $item
 */
?>
<div class="row">

    <?= $this->Html->css(['items']); ?>
    <div class="row">
        <div class="column-responsive">
            <div class="items view content">
                <h3><?=  $this->Html->link('<', ['action'=>'index'], ['class'=>'link-back']) ?>  <?= h($item->name) ?> more</h3>
                <table>
                    <tr>
                        <th><?= __('Id') ?></th>
                        <td><?= $this->Number->format($item->id) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Name') ?></th>
                        <td><?= h($item->name) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Price') ?></th>
                        <td> <?php echo $this->Number->format($item->price, [
                                'precision' => 2, // 保留2位小数
                                'places' => 2, // 保留2位小数
                                'thousands' => ',',    // 默认分割符号
                                'before' => '$', // 前缀
                                'after' => '' // 后缀
                            ])?>
                        </td>

                    </tr>
                    <tr>
                        <th><?= __('ImageSrc') ?></th>
                        <td><?= $this->Html->image('upload_img/'.$item->imageSrc, ['class'=>'detail-items-img']) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Description') ?></th>
                        <td><?= h($item->description) ?></td>
                    </tr>

                </table>
            </div>
        </div>
    </div>
