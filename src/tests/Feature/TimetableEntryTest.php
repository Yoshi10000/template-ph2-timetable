<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TimetableEntryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        $this->actingAs(User::factory()->create());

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

        (require database_path('migrations/2026_12_26_105522_add_user_id_to_timetable_entries.php'))->up();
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

    public function test_students_can_share_a_course_but_have_independent_timetables(): void
    {
        $first = auth()->user();
        $second = User::factory()->create();
        $course = $this->createCourse('CS101', 'プログラミング入門', 1, 1);
        $other = $this->createCourse('EC100', '経済学入門', 1, 1);
        $extra = $this->createCourse('DB210', 'データベース論', 2, 1);

        $this->post('/entries', ['course_id' => $course, 'user_id' => $second->id])
            ->assertRedirect('/entries');
        $this->assertTrue($first->entries()->sole()->user->is($first));

        $this->actingAs($second)->get('/entries')->assertOk()->assertDontSee('プログラミング入門');
        $this->get('/courses')->assertOk()->assertDontSee('登録済み');
        $this->post('/entries', ['course_id' => $course])->assertRedirect('/entries');
        $this->post('/entries', ['course_id' => $other])->assertSessionHasErrors('course_id');
        $this->post('/entries', ['course_id' => $extra])->assertRedirect('/entries');
        $this->get('/entries')->assertSee('プログラミング入門')->assertSee('データベース論');

        $this->actingAs($first)->get('/entries')->assertSee('プログラミング入門')->assertDontSee('データベース論');
        $second->delete();
        $this->assertDatabaseCount('timetable_entries', 1);
        $this->assertDatabaseHas('timetable_entries', ['user_id' => $first->id, 'course_id' => $course]);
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
