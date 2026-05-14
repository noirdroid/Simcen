<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\VrepcantimpresionesximpresorasTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\VrepcantimpresionesximpresorasTable Test Case
 */
class VrepcantimpresionesximpresorasTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\VrepcantimpresionesximpresorasTable
     */
    public $Vrepcantimpresionesximpresoras;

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
        $config = TableRegistry::exists('Vrepcantimpresionesximpresoras') ? [] : ['className' => 'App\Model\Table\VrepcantimpresionesximpresorasTable'];
        $this->Vrepcantimpresionesximpresoras = TableRegistry::get('Vrepcantimpresionesximpresoras', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Vrepcantimpresionesximpresoras);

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

