<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentProjectPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_list_links_to_an_internal_detail_page(): void
    {
        $project = $this->createProject();

        $this->get(route('public.projects'))
            ->assertOk()
            ->assertSee($project->title)
            ->assertSee(route('public.projects.show', $project), false)
            ->assertSee('Lihat detail project')
            ->assertDontSee('Buka demo / repository');
    }

    public function test_project_detail_shows_description_and_optional_demo_link(): void
    {
        $project = $this->createProject();

        $this->get(route('public.projects.show', $project))
            ->assertOk()
            ->assertSee($project->title)
            ->assertSee('Oleh ' . $project->student_name)
            ->assertSee($project->category)
            ->assertSee('Angkatan ' . $project->angkatan)
            ->assertSee($project->description)
            ->assertSee('href="https://example.test/project"', false)
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertSee('Kembali ke project mahasiswa');
    }

    public function test_unknown_project_detail_returns_not_found(): void
    {
        $this->get(route('public.projects.show', 999999))
            ->assertNotFound();
    }

    private function createProject(): StudentProject
    {
        return StudentProject::create([
            'title' => 'Aplikasi Monitoring Tanaman',
            'student_name' => 'Andi dan Budi',
            'angkatan' => '2024',
            'category' => 'IoT',
            'description' => "Dashboard monitoring tanaman.\nDibuat sebagai project akhir.",
            'demo_url' => 'https://example.test/project',
        ]);
    }
}
