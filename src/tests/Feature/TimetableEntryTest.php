<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TimetableEntryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('timetable_entries');
        Schema::dropIfExists('courses');

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->string('teacher')->nullable();
            $table->integer('day');
            $table->integer('period');
            $table->string('room');
            $table->integer('credits');
            $table->boolean('required');
        });

        Schema::create('timetable_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->unique()->constrained('courses');
            $table->timestamps();
        });
    }

    public function test_courses_can_be_registered_and_shown_in_the_timetable(): void
    {
        $courseId = $this->createCourse('CS101', 'プログラミング入門', 1, 1);
        $this->createCourse('EC100', '経済学入門', 1, 1);
        $this->createCourse('DB210', 'データベース論', 2, 1);

        $this->get('/courses')
            ->assertOk()
            ->assertSeeInOrder(['月曜日', 'プログラミング入門', '火曜日', 'データベース論'])
            ->assertSee('プログラミング入門')
            ->assertSee('登録');

        $this->post('/entries', ['course_id' => $courseId])
            ->assertRedirect('/entries');

        $this->get('/entries')
            ->assertOk()
            ->assertSee('月曜日')
            ->assertSee('1限')
            ->assertSee('プログラミング入門')
            ->assertSee('前田 光')
            ->assertSee('J201');

        $this->get('/courses')
            ->assertOk()
            ->assertSee('登録済み');

        $entryId = DB::table('timetable_entries')->value('id');
        $this->delete("/entries/{$entryId}")
            ->assertRedirect('/entries');

        $this->assertDatabaseCount('timetable_entries', 0);
    }

    public function test_unknown_course_ids_return_to_the_form_with_an_error(): void
    {
        $this->from('/entries/create')
            ->post('/entries', ['course_id' => 9999])
            ->assertRedirect('/entries/create')
            ->assertSessionHasErrors([
                'course_id' => '授業を一覧から選んでください',
            ]);

        $this->assertDatabaseCount('timetable_entries', 0);
    }

    public function test_another_course_in_an_occupied_time_slot_is_rejected(): void
    {
        $firstCourseId = $this->createCourse('CS101', 'プログラミング入門', 1, 1);
        $secondCourseId = $this->createCourse('EC100', '経済学入門', 1, 1);

        $this->post('/entries', ['course_id' => $firstCourseId])
            ->assertRedirect('/entries');

        $this->from('/courses')
            ->post('/entries', ['course_id' => $firstCourseId])
            ->assertRedirect('/courses')
            ->assertSessionHasErrors([
                'course_id' => 'その曜日・時限にはすでに授業が登録されています',
            ]);

        $this->from('/courses')
            ->post('/entries', ['course_id' => $secondCourseId])
            ->assertRedirect('/courses')
            ->assertSessionHasErrors([
                'course_id' => 'その曜日・時限にはすでに授業が登録されています',
            ]);

        $this->assertDatabaseCount('timetable_entries', 1);
    }

    private function createCourse(string $code, string $name, int $day, int $period): int
    {
        return DB::table('courses')->insertGetId([
            'code' => $code,
            'name' => $name,
            'teacher' => '前田 光',
            'day' => $day,
            'period' => $period,
            'room' => 'J201',
            'credits' => 2,
            'required' => true,
        ]);
    }
}
