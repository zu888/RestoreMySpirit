<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AboutpageTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AboutpageTable Test Case
 */
class AboutpageTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\AboutpageTable
     */
    protected $Aboutpage;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.Aboutpage',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Aboutpage') ? [] : ['className' => AboutpageTable::class];
        $this->Aboutpage = $this->getTableLocator()->get('Aboutpage', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Aboutpage);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\AboutpageTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
