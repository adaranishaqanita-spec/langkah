<?php

namespace Tests\Feature;

use App\Models\Pkl;
use App\Models\PklRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Hash;

class PlatformEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_accepted_students_cannot_browse_or_register_for_other_pkls(): void
    {
        $student = $this->makeUser('siswa');
        $acceptedPkl = $this->makePkl('PKL diterima');
        $otherPkl = $this->makePkl('Posisi kedua');

        PklRegistration::create([
            'user_id' => $student->id,
            'pkl_id' => $acceptedPkl->id,
            'status' => 'diterima',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $this->actingAs($student)
            ->get(route('pkls.index'))
            ->assertRedirect(route('registrations.index'));

        $this->get(route('pkls.show', $otherPkl))
            ->assertRedirect(route('registrations.index'));

        $this->post(route('pkls.register', $otherPkl))
            ->assertRedirect(route('registrations.index'));

        $this->assertDatabaseCount('pkl_registrations', 1);
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Cari PKL')
            ->assertDontSee('Info PKL');
        $this->get(route('landing'))
            ->assertSee('Pendaftaran PKL-mu sudah diterima.')
            ->assertDontSee('Posisi kedua');
    }

    public function test_students_without_an_accepted_registration_can_still_browse_pkls(): void
    {
        $student = $this->makeUser('siswa');
        $pkl = $this->makePkl('PKL tersedia');

        $this->actingAs($student)
            ->get(route('pkls.index'))
            ->assertOk()
            ->assertSee($pkl->posisi);
    }

    public function test_students_and_admins_can_change_their_own_password(): void
    {
        $student = $this->makeUser('siswa');
        $admin = $this->makeUser('admin');

        $this->actingAs($student)
            ->from(route('profile.edit'))
            ->put(route('account.password.update'), [
                'current_password' => 'current-password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('new-password-123', $student->fresh()->password));

        $this->actingAs($admin)
            ->get(route('admin.profile.password.edit'))
            ->assertOk()
            ->assertSee('Ubah password admin');

        $this->from(route('admin.profile.password.edit'))
            ->put(route('account.password.update'), [
                'current_password' => 'current-password',
                'password' => 'admin-password-123',
                'password_confirmation' => 'admin-password-123',
            ])
            ->assertRedirect(route('admin.profile.password.edit'));

        $this->assertTrue(Hash::check('admin-password-123', $admin->fresh()->password));
    }

    public function test_admin_can_edit_students_and_export_filtered_csv(): void
    {
        $admin = $this->makeUser('admin');
        $student = $this->makeUser('siswa', [
            'sekolah' => 'SMK Awal',
        ]);
        $this->makeUser('siswa', [
            'name' => '=1+1',
        ]);
        $otherStudent = $this->makeUser('siswa', [
            'name' => 'Siswa Lain',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.students.edit', $student))
            ->assertOk()
            ->assertSee($student->name);

        $this->actingAs($admin)
            ->put(route('admin.students.update', $student), [
                'name' => 'Siswa Diperbarui',
                'username' => $student->username,
                'email' => $student->email,
                'sekolah' => 'SMK Baru',
                'kelas' => 'XII',
                'nisn' => '1234567890',
                'no_telepon' => '08123456789',
                'tahun_masuk' => 2024,
            ])
            ->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'name' => 'Siswa Diperbarui',
            'sekolah' => 'SMK Baru',
            'kelas' => 'XII',
        ]);

        $response = $this->get(route('admin.students.export', ['q' => '=1']));

        $response->assertOk()->assertDownload();
        $this->assertStringContainsString("'=1+1", $response->streamedContent());
        $this->assertStringNotContainsString($otherStudent->name, $response->streamedContent());
    }

    public function test_admin_can_view_applicants_for_a_pkl(): void
    {
        $admin = $this->makeUser('admin');
        $applicant = $this->makeUser('siswa', ['name' => 'Siswa Pendaftar']);
        $unrelatedApplicant = $this->makeUser('siswa', ['name' => 'Siswa Lain']);
        $pkl = $this->makePkl('PKL dengan pendaftar');
        $otherPkl = $this->makePkl('PKL lain');

        $pkl->registrations()->create([
            'user_id' => $applicant->id,
            'status' => 'menunggu',
            'tanggal_daftar' => now()->toDateString(),
        ]);
        $otherPkl->registrations()->create([
            'user_id' => $unrelatedApplicant->id,
            'status' => 'menunggu',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pkls.applicants', $pkl))
            ->assertOk()
            ->assertSee('Siswa Pendaftar')
            ->assertDontSee('Siswa Lain');
    }

    private function makeUser(string $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => $role,
            'username' => fake()->unique()->bothify('student####'),
            'password' => 'current-password',
            'sekolah' => 'SMK Contoh',
            'kelas' => 'XI',
        ], $attributes));
    }

    private function makePkl(string $position): Pkl
    {
        return Pkl::create([
            'nama_perusahaan' => 'Perusahaan Contoh',
            'posisi' => $position,
            'lokasi' => 'Yogyakarta',
            'periode' => 'Januari - April 2027',
            'persyaratan' => 'Siswa SMK',
            'deskripsi' => 'Deskripsi peluang PKL.',
            'status' => 'tersedia',
        ]);
    }
}
