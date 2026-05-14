<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\VauxcantsolencolaxespecialidadesTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\VauxcantsolencolaxespecialidadesTable Test Case
 */
class VauxcantsolencolaxespecialidadesTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\VauxcantsolencolaxespecialidadesTable
     */
    public $Vauxcantsolencolaxespecialidades;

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
        $config = TableRegistry::exists('Vauxcantsolencolaxespecialidades') ? [] : ['className' => 'App\Model\Table\VauxcantsolencolaxespecialidadesTable'];
        $this->Vauxcantsolencolaxespecialidades = TableRegistry::get('Vauxcantsolencolaxespecialidades', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Vauxcantsolencolaxespecialidades);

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

