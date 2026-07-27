<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SystemSettingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'Super Admin']);
    }

    public function test_super_admin_can_access_system_settings_page(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->get(route('admin.settings.index'));

        $response->assertStatus(200);
        $response->assertSee('System Settings');
    }

    public function test_super_admin_can_update_system_settings(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->post(route('admin.settings.update'), [
            'hospital_name' => 'Metro Multi-Specialty Hospital',
            'tagline' => 'Excellence in Healthcare',
            'hospital_email' => 'contact@metrohospital.com',
            'hospital_phone' => '+91 98765 43210',
            'hospital_address' => '123 Health Ave, Metro City',
            'primary_color' => '#6366f1',
            'secondary_color' => '#1e1b4b',
            'accent_color' => '#4f46e5',
            'theme_preset' => 'indigo',
            'tax_percentage' => 18.00,
            'currency_symbol' => '₹',
            'currency_code' => 'INR',
            'timezone' => 'Asia/Kolkata',
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $this->assertDatabaseHas('settings', [
            'hospital_name' => 'Metro Multi-Specialty Hospital',
            'primary_color' => '#6366f1',
        ]);
    }

    public function test_super_admin_can_upload_hospital_logo(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $file = \Illuminate\Http\UploadedFile::fake()->image('hospital_logo.png', 400, 400);

        $response = $this->actingAs($user)->post(route('admin.settings.update'), [
            'hospital_name' => 'Bharda Hospital',
            'hospital_email' => 'contact@bhardahospital.com',
            'primary_color' => '#10b981',
            'secondary_color' => '#0f172a',
            'accent_color' => '#0d9488',
            'tax_percentage' => 18.00,
            'currency_symbol' => '₹',
            'currency_code' => 'INR',
            'timezone' => 'Asia/Kolkata',
            'logo' => $file,
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $setting = Setting::first();
        $this->assertNotNull($setting->logo_path);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($setting->logo_path);
    }
}

