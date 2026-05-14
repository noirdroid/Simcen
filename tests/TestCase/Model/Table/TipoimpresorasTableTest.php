<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TipoimpresorasTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TipoimpresorasTable Test Case
 */
class TipoimpresorasTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\TipoimpresorasTable
     */
    public $Tipoimpresoras;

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
        $config = TableRegistry::exists('Tipoimpresoras') ? [] : ['className' => 'App\Model\Table\TipoimpresorasTable'];
        $this->Tipoimpresoras = TableRegistry::get('Tipoimpresoras', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Tipoimpresoras);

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

