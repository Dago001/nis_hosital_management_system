<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_firewall_blocks_sql_injection_payloads(): void
    {
        $payloads = [
            "admin' OR '1'='1'--",
            "1 UNION SELECT username, password FROM users",
            "test; DROP TABLE patients;--",
            "1 AND SLEEP(5)",
            "SELECT * FROM information_schema.tables",
        ];

        foreach ($payloads as $payload) {
            $res = $this->postJson('/api/appointments/request', [
                'first_name' => $payload,
                'last_name' => 'Tester',
                'email' => 'test@example.com',
                'phone' => '08012345678',
                'appointment_date' => '2026-12-20',
                'appointment_time' => '10:00',
            ]);

            $res->assertStatus(403)
                ->assertJsonPath('code', 'SECURITY_BLOCKED');
        }
    }

    public function test_firewall_blocks_scanner_and_path_traversal_probes(): void
    {
        $this->get('/.env')->assertStatus(403);
        $this->get('/wp-login.php')->assertStatus(403);
        $this->get('/.git/config')->assertStatus(403);
        $this->get('/api/medical-team?file=../../etc/passwd')->assertStatus(403);
    }

    public function test_firewall_allows_legitimate_clinical_notes(): void
    {
        $res = $this->postJson('/api/appointments/request', [
            'first_name' => 'Ibrahim',
            'last_name' => 'Musa',
            'email' => 'ibrahim@example.com',
            'phone' => '08012345678',
            'appointment_date' => '2026-12-20',
            'appointment_time' => '10:30',
            'notes' => 'Patient reports sleep difficulty, BP > 140/90, needs lab test.',
        ]);

        $this->assertNotEquals(403, $res->getStatusCode());
    }

    public function test_security_headers_and_no_cache_on_api_responses(): void
    {
        $res = $this->getJson('/api/medical-team');

        $res->assertStatus(200)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
            ->assertHeader('Pragma', 'no-cache');

        $this->assertStringContainsString('no-store', (string) $res->headers->get('Cache-Control'));
        $this->assertNotEmpty($res->headers->get('Content-Security-Policy'));
    }

    public function test_login_locks_out_after_five_failed_attempts(): void
    {
        $email = 'lockout@immigration.gov.ng';
        RateLimiter::clear('login:' . $email . '|127.0.0.1');

        User::create([
            'name' => 'Lockout Test User',
            'email' => $email,
            'password' => Hash::make('CorrectPass123!'),
            'status' => 'active',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', [
                'email' => $email,
                'password' => 'WrongPassword!',
            ])->assertStatus(422);
        }

        // 6th attempt must be blocked with 429 Too Many Requests
        $this->postJson('/api/login', [
            'email' => $email,
            'password' => 'CorrectPass123!',
        ])->assertStatus(429);

        RateLimiter::clear('login:' . $email . '|127.0.0.1');
    }

    public function test_admin_medical_team_requires_authentication(): void
    {
        $this->getJson('/api/admin/medical-team')->assertStatus(401);
        $this->postJson('/api/admin/medical-team', [
            'name' => 'Hacker',
            'title' => 'Fake',
            'department' => 'None',
        ])->assertStatus(401);
    }

    public function test_public_policy_pages_are_accessible_without_login(): void
    {
        $this->get('/privacy-policy')->assertStatus(200)->assertSee('Privacy Policy');
        $this->get('/cookie-policy')->assertStatus(200)->assertSee('Cookie Policy');
    }
}
