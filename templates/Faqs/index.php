<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Faq> $faqs
 */
?>

<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        FAQs
    </title>
    <?= $this->Html->meta(
        'favicon.ico',
        '/webroot/assets/favicon.ico',
        ['type' => 'icon']
    ) ?>
    <!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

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

        .question {
            background-color: #f7f7f7;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
            cursor: pointer;
        }

        .answer {
            display: none;
            padding: 10px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 4px 4px;
        }

        .answer.show {
            display: block;
        }
    </style>

</head><div class="faqs index content">
    <?php if ($this->Identity->isLoggedIn()) : ?>
        <?php $loggedInUserRole = ($this->request->getAttribute('identity')->role); ?>

        <?php if ($loggedInUserRole == 'admin' || $loggedInUserRole == 'superadmin') : ?>
            <?= $this->Html->link(__('New Faq'), ['action' => 'add'], ['class' => 'button float-right', 'style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff; padding: 0 15px; margin-right: 10px;']) ?>
            <?= $this->Html->link(__('Admin FAQ List'), ['action' => 'adminindex'], ['class' => 'button float-right', 'style' => 'background-color: #1D809F; border-color: #1D809F; color: #fff; margin-right: 10px;']) ?>


        <?php endif; ?>
    <?php endif; ?>
    <h3><?= __('Faqs') ?></h3>

    <?php foreach ($faqs as $faq) : ?>
        <div class="question" onclick="toggleAnswer('answer<?php echo $faq['id']; ?>')">
            <h4 id="question<?php echo $faq['id']; ?>" class="question-heading"><?php echo $faq['question']; ?></h4>
            <div id="answer<?php echo $faq['id']; ?>" class="answer" style="display: none;"><?php echo $faq['answer']; ?></div>
        </div>
    <?php endforeach; ?>
</div>

<script>
    function toggleAnswer(id) {
        var x = document.getElementById(id);
        if (x.style.display === "none" || x.style.display === "") {
            x.style.display = "block";
        } else {
            x.style.display = "none";
        }
    }
</script>

