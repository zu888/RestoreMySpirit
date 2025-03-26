<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Blog $blog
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
<body>
<div class="row">
    <aside class="column">
        <div class="side-nav" style="word-wrap: break-word; padding-left: 15px; padding-top: 5px; background-color: #fff; border-radius: 5px; max-width: 200px;">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Blogs'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?php if (false): ?>
                <?php if (isset($this->request->getAttribute('identity')['name'])) : ?>
                    <?= $this->Html->link(__('Edit Blog'), ['action' => 'edit', $this->id], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?php endif; ?>
            <!-- These two if statements show buttons that link to the previous and next blogs (if they exist)-->
            <?php if ($previous) : ?>
                <?= $this->Html->link(__('Previous Blog: ') . $previousSummary, ['action' => 'view', $previous->id], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>
            <?php if ($next) : ?>
                <?= $this->Html->link(__('Next Blog: ') . $nextSummary, ['action' => 'view', $next->id], ['class' => 'side-nav-item']) ?>
            <?php endif; ?>

        </div>
    </aside>


    <div class="column-responsive column-80">
        <div class="blogs view content">
            <h3><?= h($blog->title) ?></h3>
            <table>
                <tr>
                    <td>Published: <?= h($blog->published) ?></td>
                </tr>

            </table>

            <div class="text" style="word-wrap: break-word;">

                <?= $this->Text->autoParagraph(h($blog->body)); ?>
            </div>
        </div>
    </div>

</div>
