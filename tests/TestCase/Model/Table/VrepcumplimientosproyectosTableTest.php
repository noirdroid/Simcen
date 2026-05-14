<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\VrepcumplimientosproyectosTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\VrepcumplimientosproyectosTable Test Case
 */
class VrepcumplimientosproyectosTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\VrepcumplimientosproyectosTable
     */
    public $Vrepcumplimientosproyectos;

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
        $config = TableRegistry::exists('Vrepcumplimientosproyectos') ? [] : ['className' => 'App\Model\Table\VrepcumplimientosproyectosTable'];
        $this->Vrepcumplimientosproyectos = TableRegistry::get('Vrepcumplimientosproyectos', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Vrepcumplimientosproyectos);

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

