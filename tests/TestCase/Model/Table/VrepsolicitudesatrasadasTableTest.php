<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\VrepsolicitudesatrasadasTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\VrepsolicitudesatrasadasTable Test Case
 */
class VrepsolicitudesatrasadasTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\VrepsolicitudesatrasadasTable
     */
    public $Vrepsolicitudesatrasadas;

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
        $config = TableRegistry::exists('Vrepsolicitudesatrasadas') ? [] : ['className' => 'App\Model\Table\VrepsolicitudesatrasadasTable'];
        $this->Vrepsolicitudesatrasadas = TableRegistry::get('Vrepsolicitudesatrasadas', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Vrepsolicitudesatrasadas);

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

