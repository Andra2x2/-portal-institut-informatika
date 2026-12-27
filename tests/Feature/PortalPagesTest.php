<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use App\Models\Tag;
use Database\Seeders\DummyPortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DummyPortalSeeder::class);
    }

    public function test_all_public_pages_return_ok(): void
    {
        foreach (['/', '/berita', '/pengumuman', '/profil', '/program-studi', '/fasilitas', '/portofolio'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_home_and_portfolio_show_published_projects_without_prototype_labels(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Portal Informasi Institut dan Portofolio Karya Mahasiswa')
            ->assertSee('Portal Institut Informatika')
            ->assertDontSee('<img', false)
            ->assertSee('Dashboard Analisis Data')
            ->assertSee('Perkembangan Teknologi Web Modern')
            ->assertDontSee('Konten contoh')
            ->assertDontSee('Proyek Draf');

        $this->get('/portofolio')
            ->assertOk()
            ->assertSee('Sistem Informasi Perpustakaan')
            ->assertSee('Web Development')
            ->assertSee('PRJ-01')
            ->assertSee('Tim Demonstrasi A')
            ->assertSee('Menampilkan 8 dari 8 proyek')
            ->assertDontSee('Konten contoh')
            ->assertDontSee('Proyek Draf');
    }

    public function test_seeded_news_and_announcements_are_present_on_public_pages(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertDontSee('<img', false)
            ->assertSee('Perkembangan Teknologi Web Modern')
            ->assertSee('Baca selengkapnya')
            ->assertSee('Pentingnya Keamanan Data bagi Pengguna Digital')
            ->assertSee('Mengolah dan Memvisualisasikan Data dengan Lebih Baik');

        $this->get('/pengumuman')
            ->assertOk()
            ->assertDontSee('<img', false)
            ->assertSee('Panduan Melihat Portofolio Proyek')
            ->assertSee('Informasi Penggunaan Filter Kategori')
            ->assertSee('Panduan Navigasi Portal');
    }

    public function test_tag_filter_is_safe_for_existing_and_unknown_tags(): void
    {
        $this->get('/portofolio?tag=internet-of-things')
            ->assertOk()
            ->assertSee('Smart Home Berbasis IoT')
            ->assertDontSee('Aplikasi Manajemen Tugas')
            ->assertSee('Menampilkan 3 dari 8 proyek');

        $this->get('/portofolio?tag=networking')
            ->assertOk()
            ->assertSee('Smart Home Berbasis IoT')
            ->assertSee('Menampilkan 1 dari 8 proyek');

        $this->get('/portofolio?tag=tag-yang-tidak-ada')
            ->assertOk()
            ->assertSee('tidak ditemukan')
            ->assertSee('Menampilkan 0 dari 8 proyek');
    }

    public function test_published_project_detail_is_visible(): void
    {
        $project = StudentProject::published()->firstOrFail();

        $this->get('/portofolio/'.$project->slug)
            ->assertOk()
            ->assertSee($project->title)
            ->assertSee($project->student_name)
            ->assertSee($project->description);
    }

    public function test_draft_project_is_hidden_from_public_list_filter_and_detail(): void
    {
        $draft = StudentProject::create([
            'title' => 'Proyek Draf Uji',
            'slug' => 'proyek-draf-uji',
            'student_name' => 'Tim Demonstrasi Uji',
            'study_program' => null,
            'year' => 2026,
            'description' => 'Proyek draf yang dibuat untuk pengujian agar tidak tampil di halaman publik.',
            'thumbnail_path' => null,
            'repository_url' => null,
            'demo_url' => null,
            'status' => 'draft',
        ]);
        $draft->tags()->attach(Tag::where('slug', 'web-development')->firstOrFail());

        $this->get('/')->assertDontSee($draft->title);
        $this->get('/portofolio')->assertDontSee($draft->title);
        $this->get('/portofolio?tag=web-development')->assertDontSee($draft->title);
        $this->get('/portofolio/'.$draft->slug)->assertNotFound();
    }

    public function test_project_and_tag_use_many_to_many_pivot(): void
    {
        $project = StudentProject::where('slug', 'sistem-informasi-perpustakaan')->firstOrFail();
        $tag = Tag::where('slug', 'database')->firstOrFail();

        $this->assertTrue($project->tags->contains($tag));
        $this->assertTrue($tag->studentProjects->contains($project));
        $this->assertDatabaseHas('project_tag', [
            'project_id' => $project->id,
            'tag_id' => $tag->id,
        ]);
    }
}
