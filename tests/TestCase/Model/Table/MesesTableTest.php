<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MesesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MesesTable Test Case
 */
class MesesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\MesesTable
     */
    public $Meses;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('Meses') ? [] : ['className' => 'App\Model\Table\MesesTable'];
        $this->Meses = TableRegistry::get('Meses', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Meses);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     */
    public function testInitialize()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}

