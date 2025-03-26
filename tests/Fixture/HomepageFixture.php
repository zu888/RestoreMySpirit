<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HomepageFixture
 */
class HomepageFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public $table = 'homepage';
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
                'firstimg' => 'Lorem ipsum dolor sit amet',
                'firsttext' => 'Lorem ipsum dolor sit amet',
                'secondimg' => 'Lorem ipsum dolor sit amet',
                'secondtext' => 'Lorem ipsum dolor sit amet',
                'servicetitle' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
