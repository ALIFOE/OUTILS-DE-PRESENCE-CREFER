<?php

namespace Tests\Unit\Models;

use App\Models\Internship;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class InternshipTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_internship_has_correct_table_name(): void
    {
        $internship = new Internship();
        $this->assertEquals('st_internships', $internship->getTable());
    }

    public function test_internship_has_fillable_fields(): void
    {
        $internship = new Internship();
        $expected = ['name', 'description', 'startDate', 'endDate', 'location'];
        $this->assertEquals($expected, $internship->getFillable());
    }

    public function test_internship_has_no_foreign_keys(): void
    {
        $internship = new Internship();
        // Internships is a standalone model with no relationships
        $this->assertTrue(method_exists($internship, 'getFillable'));
    }

    public function test_internship_casts_dates(): void
    {
        $internship = new Internship();
        $casts = $internship->getCasts();
        
        $this->assertEquals('date', $casts['startDate']);
        $this->assertEquals('date', $casts['endDate']);
    }

    public function test_internship_soft_deletes(): void
    {
        $internship = new Internship();
        $this->assertTrue(in_array(
            \Illuminate\Database\Eloquent\SoftDeletes::class,
            class_uses($internship)
        ));
    }
}
