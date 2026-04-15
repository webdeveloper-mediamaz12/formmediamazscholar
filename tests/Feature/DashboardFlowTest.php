<?php

namespace Tests\Feature;

use App\Mail\CustomerSubmissionSummaryMail;
use App\Models\ScholarApplication;
use App\Models\Session;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Contracts\Factory as SocialiteFactory;
use Laravel\Socialite\Contracts\Provider as SocialiteProvider;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Tests\TestCase;

class DashboardFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_registration_claims_existing_submission_and_opens_dashboard(): void
    {
        $application = ScholarApplication::create([
            'study_goal' => 's1',
            'study_goal_label' => 'S1 / Bachelor Degree',
            'current_challenge' => 'Computer Science',
            'english_test_status' => 'sedang_persiapan',
            'full_name' => 'Budi',
            'whatsapp' => '08123456789',
            'email' => 'budi@example.com',
            'domicile' => 'Jakarta',
            'country_target' => 'Australia',
            'status_target' => 'mahasiswa',
            'status_target_label' => 'Mahasiswa',
            'has_passport' => 'yes',
            'has_passport_label' => 'Ya',
            'has_travel_history' => 'no',
            'has_travel_history_label' => 'Tidak',
            'package_id' => 'ielts_weekday',
            'package_name' => 'IELTS Weekday Class',
            'package_price' => 3500000,
            'payment_method' => 'transfer',
            'payment_method_label' => 'Transfer Bank',
            'admin_fee' => 0,
            'total_price' => 3500000,
            'notes' => 'Test note',
            'admin_notes' => null,
            'status' => 'pending',
        ]);

        $response = $this->post('/register', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('scholar_applications', [
            'id' => $application->id,
            'email' => 'budi@example.com',
            'user_id' => User::where('email', 'budi@example.com')->value('id'),
        ]);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('IELTS Weekday Class')
            ->assertSee('Budi');
    }

    public function test_google_login_claims_existing_submission_and_opens_dashboard(): void
    {
        $application = ScholarApplication::create([
            'study_goal' => 's1',
            'study_goal_label' => 'S1 / Bachelor Degree',
            'current_challenge' => 'Computer Science',
            'english_test_status' => 'sedang_persiapan',
            'full_name' => 'Sinta',
            'whatsapp' => '08111111111',
            'email' => 'sinta@example.com',
            'domicile' => 'Bandung',
            'country_target' => 'Australia',
            'status_target' => 'mahasiswa',
            'status_target_label' => 'Mahasiswa',
            'has_passport' => 'yes',
            'has_passport_label' => 'Ya',
            'has_travel_history' => 'no',
            'has_travel_history_label' => 'Tidak',
            'package_id' => 'ielts_weekday',
            'package_name' => 'IELTS Weekday Class',
            'package_price' => 3500000,
            'payment_method' => 'transfer',
            'payment_method_label' => 'Transfer Bank',
            'admin_fee' => 0,
            'total_price' => 3500000,
            'notes' => 'Google login test',
            'admin_notes' => null,
            'status' => 'pending',
        ]);

        $this->mockGoogleUser(
            id: 'google-123',
            email: 'sinta@example.com',
            name: 'Sinta Google',
            avatar: 'https://example.com/avatar.jpg',
        );

        $this->get('/auth/google/callback')
            ->assertRedirect('/dashboard');

        $user = User::where('email', 'sinta@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('google-123', $user->google_id);
        $this->assertDatabaseHas('scholar_applications', [
            'id' => $application->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_admin_dashboard_requires_admin_role(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($customer)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Admin Dashboard');
    }

    public function test_super_admin_dashboard_requires_super_admin_role(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
        ]);

        $this->actingAs($admin)
            ->get('/super-admin/dashboard')
            ->assertForbidden();

        $this->actingAs($superAdmin)
            ->get('/super-admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Super Admin');

        $this->actingAs($superAdmin)
            ->get('/super-admin/logins')
            ->assertOk()
            ->assertSee('Aktivitas Login');
    }

    public function test_super_admin_login_activity_can_be_filtered(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
            'name' => 'Root User',
            'email' => 'root@example.com',
        ]);

        $customer = User::factory()->create([
            'role' => 'customer',
            'is_active' => true,
            'name' => 'Customer One',
            'email' => 'customer@example.com',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'name' => 'Admin One',
            'email' => 'adminone@example.com',
        ]);

        Session::query()->create([
            'id' => 'session-customer',
            'user_id' => $customer->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Customer Browser',
            'payload' => 'payload',
            'last_activity' => now()->timestamp,
        ]);

        Session::query()->create([
            'id' => 'session-admin',
            'user_id' => $admin->id,
            'ip_address' => '127.0.0.2',
            'user_agent' => 'Admin Browser',
            'payload' => 'payload',
            'last_activity' => now()->subMinute()->timestamp,
        ]);

        $this->actingAs($superAdmin)
            ->get('/super-admin/logins?role=customer&search=customer')
            ->assertOk()
            ->assertSee('Customer One')
            ->assertDontSee('Admin One');
    }

    public function test_super_admin_can_update_user_role_and_status(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->actingAs($superAdmin)
            ->patch("/super-admin/users/{$user->id}", [
                'role' => 'admin',
                'is_active' => '0',
            ])
            ->assertSessionHas('status');

        $user->refresh();

        $this->assertSame('admin', $user->role);
        $this->assertFalse($user->is_active);
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        User::factory()->create([
            'email' => 'inactive@example.com',
            'password' => 'password123',
            'role' => 'customer',
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_log_in_with_google(): void
    {
        User::factory()->create([
            'name' => 'Inactive Google',
            'email' => 'inactive-google@example.com',
            'google_id' => 'old-google-id',
            'role' => 'customer',
            'is_active' => false,
        ]);

        $this->mockGoogleUser(
            id: 'new-google-id',
            email: 'inactive-google@example.com',
            name: 'Inactive Google',
            avatar: 'https://example.com/avatar.jpg',
        );

        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_can_update_profile_and_password(): void
    {
        $user = User::factory()->create([
            'role' => 'customer',
            'password' => 'oldpassword',
        ]);

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => 'Nama Baru',
                'email' => 'baru@example.com',
                'current_password' => 'oldpassword',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertSessionHas('status');

        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);
        $this->assertTrue(Hash::check('passwordbaru123', $user->password));
    }

    public function test_planned_flow_submission_can_be_created(): void
    {
        Storage::fake('public');
        Mail::fake();

        $response = $this->post('/submit', [
            'plan_status' => 'sudah',
            'study_goal' => 's2',
            'country_target' => 'Australia',
            'current_challenge' => 'Data Science',
            'english_test_status' => 'sedang_persiapan',
            'full_name' => 'Rina Putri',
            'whatsapp' => '081234567890',
            'email' => 'rina@example.com',
            'domicile' => 'Jakarta',
            'status_target' => 'mahasiswa',
            'has_passport' => 'yes',
            'has_travel_history' => 'no',
            'package_id' => 'ielts_weekend',
            'payment_method' => 'transfer',
            'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            'agree' => '1',
        ]);

        $application = ScholarApplication::first();

        $response->assertRedirect('/success/'.$application?->id);
        $this->assertNotNull($application);
        $this->assertSame('sudah', $application->plan_status);
        $this->assertSame('IELTS Weekend Class', $application->service_name);
        Storage::disk('public')->assertExists($application->payment_proof_path);
        Mail::assertSent(CustomerSubmissionSummaryMail::class, function (CustomerSubmissionSummaryMail $mail) use ($application) {
            return $mail->hasTo('rina@example.com')
                && $mail->application->is($application);
        });
    }

    public function test_exploratory_flow_submission_can_be_created(): void
    {
        Storage::fake('public');
        Mail::fake();

        $response = $this->post('/submit', [
            'plan_status' => 'belum',
            'full_name' => 'Aldi Pratama',
            'whatsapp' => '081298765432',
            'email' => 'aldi@example.com',
            'domicile' => 'Bandung',
            'status_target' => 'fresh_graduate',
            'has_passport' => 'no',
            'has_travel_history' => 'no',
            'major_clarity' => 'belum',
            'country_clarity' => 'belum',
            'university_clarity' => 'belum',
            'confusion_area' => 'Masih bingung pilih jurusan dan negara.',
            'search_stage' => 'Masih tahap cari informasi awal.',
            'current_knowledge' => 'Baru tahu beberapa negara tujuan populer.',
            'guidance_interest' => 'yes',
            'mentoring_preference' => 'one_on_one',
            'preparation_timeline' => 'tahun_depan',
            'wants_initial_consultation' => 'yes',
            'mentor_id' => 'irene',
            'payment_method' => 'qris',
            'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            'agree' => '1',
        ]);

        $application = ScholarApplication::first();

        $response->assertRedirect('/success/'.$application?->id);
        $this->assertNotNull($application);
        $this->assertSame('belum', $application->plan_status);
        $this->assertSame('Irene Agustin', $application->mentor_name);
        $this->assertNull($application->study_goal);
        Storage::disk('public')->assertExists($application->payment_proof_path);
        Mail::assertSent(CustomerSubmissionSummaryMail::class, function (CustomerSubmissionSummaryMail $mail) use ($application) {
            return $mail->hasTo('aldi@example.com')
                && $mail->application->is($application);
        });
    }

    private function mockGoogleUser(string $id, string $email, string $name, ?string $avatar = null): void
    {
        $socialiteUser = \Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn($id);
        $socialiteUser->shouldReceive('getEmail')->andReturn($email);
        $socialiteUser->shouldReceive('getName')->andReturn($name);
        $socialiteUser->shouldReceive('getNickname')->andReturn(null);
        $socialiteUser->shouldReceive('getAvatar')->andReturn($avatar);

        $provider = \Mockery::mock(SocialiteProvider::class);
        $provider->shouldReceive('stateless')->andReturnSelf();
        $provider->shouldReceive('user')->andReturn($socialiteUser);

        $factory = \Mockery::mock(SocialiteFactory::class);
        $factory->shouldReceive('driver')->with('google')->andReturn($provider);

        $this->app->instance(SocialiteFactory::class, $factory);
    }
}
