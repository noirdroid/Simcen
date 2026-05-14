<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\VrepcantsolxespecilalidadesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\VrepcantsolxespecilalidadesTable Test Case
 */
class VrepcantsolxespecilalidadesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\VrepcantsolxespecilalidadesTable
     */
    public $Vrepcantsolxespecilalidades;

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
        $config = TableRegistry::exists('Vrepcantsolxespecilalidades') ? [] : ['className' => 'App\Model\Table\VrepcantsolxespecilalidadesTable'];
        $this->Vrepcantsolxespecilalidades = TableRegistry::get('Vrepcantsolxespecilalidades', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Vrepcantsolxespecilalidades);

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

