<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\AccionesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\AccionesTable Test Case
 */
class AccionesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\AccionesTable
     */
    public $Acciones;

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
        $config = TableRegistry::exists('Acciones') ? [] : ['className' => 'App\Model\Table\AccionesTable'];
        $this->Acciones = TableRegistry::get('Acciones', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Acciones);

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

