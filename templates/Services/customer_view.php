<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Service $selectedService
 * @var \iterable<\App\Model\Entity\Service> $services
 */
?>

<?php $this->start('main_content'); ?>

<section class="py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="row gx-4 gx-lg-5 align-items-center">
            <div class="col-md-6">
                <?= $this->Html->image('../' . $selectedService->image, [
                    'class' => 'card-img-top mb-5 mb-md-0',
                    'alt' => $selectedService->name,
                ]) ?>
            </div>
            <div class="col-md-6">

                <h1 class="display-5 fw-bolder"><?= h($selectedService->name) ?></h1>
                <div class="fs-5 mb-5">
                    <span><?= '$'.h($selectedService-> cost) ?></span>
                </div>
                <div class="small mb-1"><?= h($selectedService->duration) ?></div>
                <p class="lead"><?= h($selectedService->description) ?></p>
                <div class="d-flex">
                    <?= $this->Html->link('Make a Booking', ['controller' => 'Appointments',
                        'action' => 'booking'], ['class' => 'btn btn-outline-dark flex-shrink-0']) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->end(); ?>


<?php $this->start('services_content'); ?>

<div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
    <?php foreach ($services as $service): ?>
        <?php if ($service->id !== $selectedService->id): ?>
            <?php if (!$service->archived): ?>
                <div class="col mb-5">
                    <div class="card h-100">
                        <!-- Product image-->
                        <?= $this->Html->image('../' . $service->image, [
                            'style' => 'max-width: 400px; max-height: 180px;',
                            'class' => 'card-img-top',
                            'alt' => $service->name
                        ]) ?>
                        <!-- Product details-->
                        <div class="card-body p-4">
                            <div class="text-center">
                                <!-- Product name-->
                                <h5 class="fw-bolder"><?= $service->name ?></h5>
                                <!-- Product price-->
                                $<?= $service->cost ?>
                            </div>
                        </div>
                        <!-- Product actions-->
                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <div class="text-center">
                                <?= $this->Html->link('Learn More', ['controller' => 'Services', 'action' => 'customerView', $service->id, $service->name], ['class' => 'btn btn-outline-dark mt-auto']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    <?php endforeach; ?>
</div>


<?php $this->end(); ?>
