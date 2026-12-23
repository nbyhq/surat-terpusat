<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    private function loginOperator(): User
    {
        $user = User::factory()->create([
            'name' => 'Operator Pengujian',
            'username' => 'operator',
            'is_active' => true,
        ]);

        $this->actingAs($user);

        return $user;
    }

    private function createLog(
        User $operator,
        array $overrides = []
    ): ActivityLog {
        // created_at tidak termasuk fillable, jadi simpan terpisah.
        $createdAt = $overrides['created_at'] ?? null;
        unset($overrides['created_at']);

        $log = ActivityLog::create(array_merge([
            'user_id' => $operator->id,
            'action' => 'tenant.created',
            'subject_type' => 'App\Models\Tenant',
            'subject_id' => 1,
            'details' => [
                'name' => 'Tenant Aurora',
                'unit' => 'Gedung Pengujian',
            ],
            'ip_address' => '192.0.2.10',
        ], $overrides));

        // Atur tanggal secara langsung agar tidak terabaikan mass assignment.
        if ($createdAt !== null) {
            $log->created_at = $createdAt;
            $log->save();
        }

        return $log;
    }

    public function test_guest_cannot_access_activity_log(): void
    {
        $this->get(route('operator.activity-logs.index'))
            ->assertRedirect(route('login'));
    }

    public function test_operator_can_view_activity_log(): void
    {
        $operator = $this->loginOperator();

        $this->createLog($operator);

        $this->get(route('operator.activity-logs.index'))
            ->assertOk()
            ->assertSeeText('Activity Log')
            ->assertSeeText('Riwayat Aktivitas')
            ->assertSeeText('Tambah tenant')
            ->assertSeeText('Operator Pengujian')
            ->assertSeeText('Tenant Aurora')
            ->assertSeeText('192.0.2.10');
    }

    public function test_operator_can_search_activity_details(): void
    {
        $operator = $this->loginOperator();

        $this->createLog($operator, [
            'details' => [
                'name' => 'Kantor Merah',
            ],
        ]);

        $this->createLog($operator, [
            'action' => 'tenant.updated',
            'details' => [
                'name' => 'Kantor Biru',
            ],
        ]);

        $this->get(route('operator.activity-logs.index', [
            'search' => 'Kantor Merah',
        ]))
            ->assertOk()
            ->assertSeeText('Kantor Merah')
            ->assertDontSeeText('Kantor Biru');
    }

    public function test_operator_can_filter_by_activity_type(): void
    {
        $operator = $this->loginOperator();

        $this->createLog($operator, [
            'action' => 'tenant.created',
            'details' => ['name' => 'Tenant Untuk Pengujian'],
        ]);

        $this->createLog($operator, [
            'action' => 'pickup.completed',
            'details' => ['reference_no' => 'ST-TEST-000001'],
        ]);

        $this->get(route('operator.activity-logs.index', [
            'action' => 'pickup.completed',
        ]))
            ->assertOk()
            ->assertSeeText('Serah terima selesai')
            ->assertSeeText('ST-TEST-000001')
            ->assertDontSeeText('Tenant Untuk Pengujian');
    }

    public function test_operator_can_filter_activity_by_date_range(): void
    {
        $operator = $this->loginOperator();

        $this->createLog($operator, [
            'details' => ['name' => 'Aktivitas Lama'],
            'created_at' => now()->subDays(3),
        ]);

        $this->createLog($operator, [
            'details' => ['name' => 'Aktivitas Hari Ini'],
            'created_at' => now(),
        ]);

        $today = now()->toDateString();

        $this->get(route('operator.activity-logs.index', [
            'date_from' => $today,
            'date_to' => $today,
        ]))
            ->assertOk()
            ->assertSeeText('Aktivitas Hari Ini')
            ->assertDontSeeText('Aktivitas Lama');
    }

    public function test_date_to_must_not_be_before_date_from(): void
    {
        $this->loginOperator();

        $this->get(route('operator.activity-logs.index', [
            'date_from' => '2026-12-08',
            'date_to' => '2026-12-07',
        ]))
            ->assertSessionHasErrors(['date_to']);
    }

    public function test_operator_can_search_activity_by_user(): void
    {
        $operator = $this->loginOperator();
        $other = User::create([
            'name' => 'Petugas Lain',
            'username' => 'petugas-lain',
            'email' => 'lain@example.test',
            'password' => 'password',
            'is_active' => true,
        ]);

        $this->createLog($operator, ['details' => ['name' => 'Log Milik Operator']]);
        $this->createLog($other, ['details' => ['name' => 'Log Milik Petugas Lain']]);

        $this->get(route('operator.activity-logs.index', ['search' => 'petugas-lain']))
            ->assertOk()
            ->assertSeeText('Log Milik Petugas Lain')
            ->assertDontSeeText('Log Milik Operator');
    }
}
