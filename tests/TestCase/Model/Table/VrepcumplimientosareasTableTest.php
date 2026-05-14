<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\VrepcumplimientosareasTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\VrepcumplimientosareasTable Test Case
 */
class VrepcumplimientosareasTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\VrepcumplimientosareasTable
     */
    public $Vrepcumplimientosareas;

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
        $config = TableRegistry::exists('Vrepcumplimientosareas') ? [] : ['className' => 'App\Model\Table\VrepcumplimientosareasTable'];
        $this->Vrepcumplimientosareas = TableRegistry::get('Vrepcumplimientosareas', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Vrepcumplimientosareas);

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

