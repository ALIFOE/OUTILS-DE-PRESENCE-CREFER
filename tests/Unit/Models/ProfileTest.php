<?php

namespace Tests\Unit\Models;

use App\Models\Profile;
use PHPUnit\Framework\TestCase;
use Tests\CreatesApplication;

class ProfileTest extends TestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createApplication();
    }

    public function test_profile_has_correct_table_name(): void
    {
        $profile = new Profile();
        $this->assertEquals('profiles', $profile->getTable());
    }

    public function test_profile_has_cycle_relationship(): void
    {
        $profile = new Profile();
        $relation = $profile->cycle();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
    }

    public function test_profile_has_classroom_relationship(): void
    {
        $profile = new Profile();
        $relation = $profile->classroom();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
    }

    public function test_profile_has_many_student_events(): void
    {
        $profile = new Profile();
        $relation = $profile->studentEvents();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
    }

    public function test_profile_has_many_attendances(): void
    {
        $profile = new Profile();
        $relation = $profile->attendances();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
    }

    public function test_profile_has_many_profile_academic_years(): void
    {
        $profile = new Profile();
        $relation = $profile->profileAcademicYears();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
    }

    public function test_profile_has_full_name_attribute(): void
    {
        $profile = new Profile([
            'first_name' => 'Jean',
            'last_name' => 'Dupont'
        ]);
        
        $this->assertEquals('Jean Dupont', $profile->full_name);
    }

    public function test_profile_casts_address_to_array(): void
    {
        $profile = new Profile();
        $casts = $profile->getCasts();
        
        $this->assertEquals('array', $casts['address']);
        $this->assertEquals('array', $casts['emergency']);
    }
}
