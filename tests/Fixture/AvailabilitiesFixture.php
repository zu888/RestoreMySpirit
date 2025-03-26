<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AvailabilitiesFixture
 */
class AvailabilitiesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'customer_id' => 1,
                'dayOfWeek' => 1,
                'start_time' => '2023-04-18 02:22:00',
                'end_time' => '2023-04-18 02:22:00',
                'duration' => 1,
                'bufferTime' => 1,
            ],
        ];
        parent::init();
    }
}
