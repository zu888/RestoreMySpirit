<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Blog> $blogs
 */
?>


<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <link href="https://fonts.googleapis.com/css?family=Raleway:400,700" rel="stylesheet">

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'cake']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

    <style>
        body {
            background-color: #1D809F;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }


        body::after {
            content: "";
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: -1;
            opacity: 0.5;
            filter: brightness(50%);
        }



        .top-nav {
            background-color: rgba(255, 255, 255);
        }
    </style>
</head>

<div class="blogs index content">
    <?php if ($this->Identity->isLoggedIn()) : ?>
        <?php $loggedInUserRole = ($this->request->getAttribute('identity')->role); ?>
        <!-- if the user is an admin, gives the add option.-->
        <?php if ($loggedInUserRole == 'admin' || $loggedInUserRole == 'superadmin'): ?>
            <?= $this->Html->link(__('New Blog'), ['action' => 'add'], ['class' => 'button float-right', 'style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff']) ?>
        <?php endif; ?>
    <?php endif; ?>

    <h3><?= __('Blogs') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('Title') ?></th>
                    <th><?= $this->Paginator->sort('published') ?></th>
                    <th class="actions"><?= __('') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($blogs as $blog) : ?>
                <tr>
                    <td><?= h($blog->title) ?></td>

                    <td><?= h($blog->published) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $blog->id]) ?>
                        <?php if ($this->Identity->isLoggedIn()) : ?>
                            <?php $loggedInUserRole = ($this->request->getAttribute('identity')->role); ?>
                            <?php if ($loggedInUserRole == 'admin'|| $loggedInUserRole == 'superadmin'): ?>
                            <!-- if the user is an admin, gives the edit and delete options.-->
                                <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $blog->id], ['confirm' => __('Are you sure you want to delete # {0}?', $blog->id)]) ?>
                                <?= $this->Html->link(__('Edit'), ['action' => 'edit', $blog->id]) ?>
                            <?php endif; ?>
                        <?php endif; ?>
                             </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} blog(s) out of {{count}} total')) ?></p>
    </div>
</div>
