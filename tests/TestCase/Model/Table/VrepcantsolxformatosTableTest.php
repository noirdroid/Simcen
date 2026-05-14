<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\VrepcantsolxformatosTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\VrepcantsolxformatosTable Test Case
 */
class VrepcantsolxformatosTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\VrepcantsolxformatosTable
     */
    public $Vrepcantsolxformatos;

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
        $config = TableRegistry::exists('Vrepcantsolxformatos') ? [] : ['className' => 'App\Model\Table\VrepcantsolxformatosTable'];
        $this->Vrepcantsolxformatos = TableRegistry::get('Vrepcantsolxformatos', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Vrepcantsolxformatos);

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

