<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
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

<!--View Customer-->

<main class="main">
    <div class="container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>
</main>
<footer>
</footer>
</body>
</html>
<body id="page-top">
<div class="row">
    <aside class="column">
        <div class="side-nav" style="background-color: #fff; border-radius: 10px; padding-left: 20px; padding-top: 20px;">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Details'), ['action' => 'edit', $customer->id], ['class' => 'side-nav-item']) ?>
          <?= $this->Html->link(__('Change Password'), ['action' => 'changepassword'], ['class' => 'side-nav-item']) ?>
                   </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="customers view content">
            <h3>Customer Information</h3>
            <table>
                <tr>
                    <th><?= __('First Name') ?></th>
                    <td><?= h($customer->first_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Last Name') ?></th>
                    <td><?= h($customer->last_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($customer->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phone No') ?></th>
                    <td><?= h($customer->phone_no) ?></td>
                </tr>
                <tr >
                    <th><?= __('Username') ?></th>
                    <td><?= h($customer->username) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email permission') ?></th>
                    <td><?= $customer->isCorrespondence() ? __('Yes') : __('No') ?></td>
                </tr>
                <tr style="display:none">
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($customer->id) ?></td>
                </tr>
                </tr>
            </table>
            <div class="text" style="display:none">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($customer->description)); ?>
                </blockquote>
            </div>

            <div class="related">
                <h4><?= __('Related Appointments') ?></h4>
                <?php if (!empty($customer->appointments)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('ID') ?></th>
                            <th><?= __('Date') ?></th>
                            <th><?= __('Time') ?></th>
                            <th><?= __('Service Name') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                            <th class="payment"><?= __('Payment') ?></th>
                        </tr>
                        <?php foreach ($customer->appointments as $appointments) : ?>
                        <tr>
                            <td><?= h($appointments->id) ?></td>
                            <td><?= h($appointments->start_time->format('Y-m-d')) ?></td>
                            <td><?= h($appointments->start_time->format('g:i a')) ?></td>
                            <td><?= h($appointments->service->name) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Appointments', 'action' => 'customerview', $appointments->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Appointments', 'action' => 'editbooking', $appointments->id]) ?>

                            </td>

                            <td class="payment">
                                <?php if (!$appointments->payment): ?>
                                    <?php
                                    echo $this->Form->create(null, ['url' => ['controller' => 'Customers', 'action' => 'checkout', $appointments->id]]);
                                    echo $this->Form->submit('Pay', ['style' => 'background-color: #1D809F; color: white;']);
                                    echo $this->Form->end();
                                    ?>
<!--                                --><?php //else: ?>
<!--                                    --><?php //= $this->Html->link(__('View Invoice'), ['controller' => 'Customers', 'action' => 'downloadTaxInvoice', $appointments->id], ['class' => 'button', 'style' => 'background-color: #1D809F; color: white;']) ?>
                                <?php endif; ?>
                            </td>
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
