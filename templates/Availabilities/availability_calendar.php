<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Availability> $availabilities
 */


echo $this->Html->css('//cdn.jsdelivr.net/npm/fullcalendar@5.10.0/main.min.css', ['block'=>true]);
echo $this->Html->script('//cdn.jsdelivr.net/npm/fullcalendar@6.1.5/index.global.min.js', ['block' =>true]);

?>
<div class="availabilities index content">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= __('Calendar') ?></h1>
        <a href="<?=$this->Url->build(['action' => 'add'])?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus-circle fa-sm text-white-50"></i> New Availability</a>
    </div>
    <div id="calendar"></div>

</div>

<script>
    $(document).ready(function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            timeZone: 'UTC',
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: '<?= $this->Url->build(['controller' => 'Availabilities', 'action' => 'availabilityCalendar', '_ext' => 'json']) ?>'
        });
        calendar.render();

    });
</script>

