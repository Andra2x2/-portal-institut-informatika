<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\DummyPortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DummyPortalSeeder::class);
    }

    public function test_guest_cannot_access_admin_pages_or_actions(): void
    {
        $project = StudentProject::firstOrFail();
        $tag = Tag::firstOrFail();

        foreach ([
            '/admin',
            '/admin/projects',
            '/admin/projects/create',
            '/admin/projects/'.$project->id.'/edit',
            '/admin/tags',
            '/admin/tags/create',
            '/admin/tags/'.$tag->id.'/edit',
        ] as $path) {
            $this->get($path)->assertRedirect(route('admin.login'));
        }

        $this->post('/admin/projects', [])->assertRedirect(route('admin.login'));
        $this->put('/admin/projects/'.$project->id, [])->assertRedirect(route('admin.login'));
        $this->delete('/admin/projects/'.$project->id)->assertRedirect(route('admin.login'));
        $this->post('/admin/tags', [])->assertRedirect(route('admin.login'));
        $this->put('/admin/tags/'.$tag->id, [])->assertRedirect(route('admin.login'));
        $this->delete('/admin/tags/'.$tag->id)->assertRedirect(route('admin.login'));
        $this->delete('/admin/logout')->assertRedirect(route('admin.login'));

        $this->assertDatabaseCount('student_projects', 8);
        $this->assertDatabaseCount('tags', 8);
    }

    public function test_admin_can_login_and_logout(): void
    {
        $password = Str::random(20);
        $user = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make($password),
        ]);

        $this->get(route('admin.login'))->assertOk()->assertSee('Masuk Admin');

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'kata-sandi-salah',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => $password,
            'remember' => true,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('admin.dashboard'))->assertOk();

        $this->delete(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_dashboard_shows_database_counts_and_links(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin Portal')
            ->assertSee(route('admin.projects.create'))
            ->assertSee(route('admin.tags.index'))
            ->assertSee('8')
            ->assertSee('0');
    }

    public function test_admin_index_pages_render_compiled_delete_confirmation_dialogs(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.projects.index'))
            ->assertOk()
            ->assertSee('Kelola Proyek')
            ->assertSee('Sistem Informasi Perpustakaan')
            ->assertSee('role="dialog"', false)
            ->assertDontSee('<x-admin.delete-form', false);

        $this->actingAs($admin)
            ->get(route('admin.tags.index'))
            ->assertOk()
            ->assertSee('Kelola Tag')
            ->assertSee('role="dialog"', false)
            ->assertDontSee('<x-admin.delete-form', false);
    }

    public function test_admin_can_create_project_with_multiple_tags(): void
    {
        $web = Tag::where('slug', 'web-development')->firstOrFail();
        $iot = Tag::where('slug', 'internet-of-things')->firstOrFail();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.projects.store'), [
                'title' => 'Proyek Baru Uji',
                'slug' => 'proyek-baru-uji',
                'student_name' => 'Tim Uji',
                'study_program' => 'Teknik Informatika',
                'year' => 2026,
                'description' => 'Deskripsi proyek uji dengan dua tag.',
                'repository_url' => 'https://example.test/repo',
                'demo_url' => 'https://example.test/demo',
                'status' => 'published',
                'tags' => [$web->id, $iot->id],
            ])
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHas('status');

        $project = StudentProject::where('slug', 'proyek-baru-uji')->firstOrFail();
        $this->assertDatabaseHas('student_projects', [
            'id' => $project->id,
            'title' => 'Proyek Baru Uji',
            'student_name' => 'Tim Uji',
            'status' => 'published',
            'repository_url' => 'https://example.test/repo',
        ]);
        $this->assertDatabaseHas('project_tag', ['project_id' => $project->id, 'tag_id' => $web->id]);
        $this->assertDatabaseHas('project_tag', ['project_id' => $project->id, 'tag_id' => $iot->id]);
        $this->assertCount(2, $project->tags);

        $this->get('/portofolio/proyek-baru-uji')->assertOk()->assertSee('Proyek Baru Uji');
    }

    public function test_project_form_validation_rejects_invalid_input(): void
    {
        $admin = User::factory()->create();
        $existing = StudentProject::firstOrFail();

        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => '',
            'slug' => 'Slug Tidak Valid',
            'student_name' => '',
            'description' => '',
            'status' => 'arsip',
            'repository_url' => 'javascript:alert(1)',
            'demo_url' => 'bukan-url',
            'tags' => [99999],
        ])->assertSessionHasErrors([
            'title', 'slug', 'student_name', 'description', 'status',
            'repository_url', 'demo_url', 'tags.0',
        ]);

        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'Duplikat Slug',
            'slug' => $existing->slug,
            'student_name' => 'Tim Uji',
            'description' => 'Deskripsi uji.',
            'status' => 'draft',
            'tags' => [Tag::firstOrFail()->id],
        ])->assertSessionHasErrors('slug');

        $this->actingAs($admin)->post(route('admin.projects.store'), [
            'title' => 'Tanpa Tag',
            'slug' => 'tanpa-tag',
            'student_name' => 'Tim Uji',
            'description' => 'Deskripsi uji.',
            'status' => 'draft',
            'tags' => [],
        ])->assertSessionHasErrors('tags');

        $this->assertDatabaseCount('student_projects', 8);
    }

    public function test_admin_can_edit_project_and_replace_tags(): void
    {
        $project = StudentProject::where('slug', 'sistem-informasi-perpustakaan')->firstOrFail();
        $oldTag = Tag::where('slug', 'database')->firstOrFail();
        $newTag = Tag::where('slug', 'artificial-intelligence')->firstOrFail();

        $this->assertDatabaseHas('project_tag', ['project_id' => $project->id, 'tag_id' => $oldTag->id]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.projects.edit', $project))
            ->assertOk()
            ->assertSee('Edit Proyek Mahasiswa');

        $this->actingAs(User::factory()->create())
            ->put(route('admin.projects.update', $project), [
                'title' => 'Judul Diperbarui',
                'slug' => $project->slug,
                'student_name' => 'Tim Diperbarui',
                'description' => 'Deskripsi diperbarui.',
                'status' => 'draft',
                'tags' => [$newTag->id],
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('student_projects', [
            'id' => $project->id,
            'title' => 'Judul Diperbarui',
            'student_name' => 'Tim Diperbarui',
            'status' => 'draft',
        ]);
        $this->assertDatabaseMissing('project_tag', ['project_id' => $project->id, 'tag_id' => $oldTag->id]);
        $this->assertDatabaseHas('project_tag', ['project_id' => $project->id, 'tag_id' => $newTag->id]);
        $this->get('/portofolio/'.$project->slug)->assertNotFound();
    }

    public function test_admin_can_delete_project_and_its_pivot_rows(): void
    {
        $project = StudentProject::where('slug', 'aplikasi-kasir-digital')->firstOrFail();

        $this->assertDatabaseHas('project_tag', ['project_id' => $project->id]);

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('student_projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('project_tag', ['project_id' => $project->id]);
        $this->assertDatabaseCount('student_projects', 7);
    }

    public function test_admin_can_create_edit_and_delete_tags(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.tags.store'), [
            'name' => 'Keamanan Siber',
            'slug' => 'keamanan-siber',
        ])->assertRedirect(route('admin.tags.index'));

        $tag = Tag::where('slug', 'keamanan-siber')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.tags.store'), [
            'name' => 'Keamanan Siber',
            'slug' => 'keamanan-siber',
        ])->assertSessionHasErrors(['name', 'slug']);

        $this->actingAs($admin)->post(route('admin.tags.store'), [
            'name' => 'Slug Salah',
            'slug' => 'Slug Salah',
        ])->assertSessionHasErrors('slug');

        $this->actingAs($admin)->put(route('admin.tags.update', $tag), [
            'name' => 'Keamanan Jaringan',
            'slug' => 'keamanan-jaringan',
        ])->assertRedirect(route('admin.tags.index'));

        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'name' => 'Keamanan Jaringan',
            'slug' => 'keamanan-jaringan',
        ]);

        $this->actingAs($admin)->delete(route('admin.tags.destroy', $tag))
            ->assertRedirect(route('admin.tags.index'));

        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    }

    public function test_one_tag_can_be_attached_to_many_projects_and_deleting_tag_keeps_projects(): void
    {
        $tag = Tag::where('slug', 'networking')->firstOrFail();
        $projects = StudentProject::published()->limit(2)->get();

        foreach ($projects as $project) {
            $this->actingAs(User::factory()->create())
                ->put(route('admin.projects.update', $project), [
                    'title' => $project->title,
                    'slug' => $project->slug,
                    'student_name' => $project->student_name,
                    'description' => $project->description,
                    'status' => $project->status,
                    'tags' => [$tag->id],
                ])
                ->assertRedirect(route('admin.projects.index'));
        }

        $this->assertSame(2, $tag->studentProjects()->count());
        $this->assertSame(2, DB::table('project_tag')->where('tag_id', $tag->id)->count());

        $this->actingAs(User::factory()->create())
            ->delete(route('admin.tags.destroy', $tag))
            ->assertRedirect(route('admin.tags.index'));

        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
        $this->assertDatabaseMissing('project_tag', ['tag_id' => $tag->id]);
        $this->assertDatabaseCount('student_projects', 8);
    }

    public function test_project_thumbnail_upload_validates_type_and_stores_file(): void
    {
        $admin = User::factory()->create();
        $validPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII=', true);
        $pngPath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'iic-valid-test.png';
        file_put_contents($pngPath, $validPng);

        $uploaded = new UploadedFile($pngPath, 'thumbnail.png', 'image/png', null, true);
        $tagId = Tag::firstOrFail()->id;

        try {
            $this->actingAs($admin)->post(route('admin.projects.store'), [
                'title' => 'Proyek Unggah Gambar',
                'slug' => 'proyek-unggah-gambar',
                'student_name' => 'Tim Uji',
                'description' => 'Deskripsi uji unggah gambar.',
                'status' => 'published',
                'tags' => [$tagId],
                'thumbnail' => $uploaded,
            ])->assertRedirect(route('admin.projects.index'));

            $project = StudentProject::where('slug', 'proyek-unggah-gambar')->firstOrFail();
            $this->assertStringStartsWith('images/projects/', $project->thumbnail_path);
            $this->assertFileExists(public_path($project->thumbnail_path));

            $this->actingAs($admin)->post(route('admin.projects.store'), [
                'title' => 'Gambar Tidak Valid',
                'slug' => 'gambar-tidak-valid',
                'student_name' => 'Tim Uji',
                'description' => 'Deskripsi uji.',
                'status' => 'draft',
                'tags' => [$tagId],
                'thumbnail' => UploadedFile::fake()->create('catatan.txt', 10, 'text/plain'),
            ])->assertSessionHasErrors('thumbnail');
        } finally {
            if (isset($project) && is_file(public_path($project->thumbnail_path))) {
                unlink(public_path($project->thumbnail_path));
            }
            if (is_file($pngPath)) {
                unlink($pngPath);
            }
        }
    }
}
