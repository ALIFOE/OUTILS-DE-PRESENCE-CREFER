<?php

namespace Tests\Unit\Models;

use App\Models\Practice;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class PracticeTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_practice_has_correct_table_name(): void
    {
        $practice = new Practice();
        $this->assertEquals('st_practices', $practice->getTable());
    }

    public function test_practice_has_fillable_fields(): void
    {
        $practice = new Practice();
        $expected = ['name', 'description'];
        $this->assertEquals($expected, $practice->getFillable());
    }

    public function test_practice_has_many_attendances(): void
    {
        $practice = new Practice();
        $relation = $practice->attendances();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertEquals('practice_id', $relation->getForeignKeyName());
    }

    public function test_practice_soft_deletes(): void
    {
        $practice = new Practice();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($practice)
        ));
    }
}
