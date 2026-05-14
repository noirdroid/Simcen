<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MotivosrechazosTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MotivosrechazosTable Test Case
 */
class MotivosrechazosTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\MotivosrechazosTable
     */
    public $Motivosrechazos;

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
        $config = TableRegistry::exists('Motivosrechazos') ? [] : ['className' => 'App\Model\Table\MotivosrechazosTable'];
        $this->Motivosrechazos = TableRegistry::get('Motivosrechazos', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Motivosrechazos);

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

