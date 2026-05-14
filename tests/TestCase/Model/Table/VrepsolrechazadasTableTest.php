<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\VrepsolrechazadasTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\VrepsolrechazadasTable Test Case
 */
class VrepsolrechazadasTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\VrepsolrechazadasTable
     */
    public $Vrepsolrechazadas;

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
        $config = TableRegistry::exists('Vrepsolrechazadas') ? [] : ['className' => 'App\Model\Table\VrepsolrechazadasTable'];
        $this->Vrepsolrechazadas = TableRegistry::get('Vrepsolrechazadas', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Vrepsolrechazadas);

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

