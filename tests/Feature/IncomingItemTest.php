<?php

namespace Tests\Feature;

use App\Jobs\SendMailNotification;
use App\Mail\IncomingItemReceivedMail;
use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\IncomingItem;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class IncomingItemTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $username = 'operator'): User
    {
        return User::create([
            'name' => ucfirst($username),
            'username' => $username,
            'email' => $username . '@example.test',
            'password' => 'password',
            'is_active' => true,
        ]);
    }

    private function createEmployee(): Employee
    {
        return Employee::create([
            'nipeg' => 'TEST000001',
            'name' => 'Pegawai Pengujian',
            'email' => 'pegawai@example.test',
            'directorate' => 'Direktorat Demo',
            'division' => 'Divisi Demo',
            'section' => 'Bagian Demo',
            'job_title' => 'Staf Demo',
        ]);
    }

    private function createTenant(): Tenant
    {
        return Tenant::create([
            'name' => 'Tenant Pengujian',
            'location' => 'Gedung Pengujian',
            'pic_name' => 'PIC Demo',
            'pic_whatsapp' => '081234567890',
            'pic_email' => 'pic@example.test',
            'is_active' => true,
        ]);
    }

    public function test_authenticated_operator_can_open_input_form(): void
    {
        $operator = $this->createUser();
        $this->createEmployee();
        $this->createTenant();

        $this->actingAs($operator)
            ->get(route('operator.incoming-items.create'))
            ->assertOk()
            ->assertSee('Penerimaan Surat & Paket')
            ->assertSee('Pegawai Pengujian')
            ->assertSee('Tenant Pengujian')
            ->assertSee('Catatan')
            ->assertSee('name="notes"', false);
    }

    public function test_guest_cannot_open_input_form(): void
    {
        $this->get(route('operator.incoming-items.create'))
            ->assertRedirect(route('login'));
    }

    public function test_operator_can_record_incoming_letter_for_employee(): void
    {
        Mail::fake();

        $operator = $this->createUser();
        $employee = $this->createEmployee();

        $this->actingAs($operator)
            ->post(route('operator.incoming-items.store'), [
                'arrived_at' => now()->format('Y-m-d\TH:i'),
                'sender_name' => 'PT Pos Indonesia',
                'recipient_type' => 'employee',
                'employee_nipeg' => $employee->nipeg,
                'item_type' => 'letter',
                'category' => 'official',
                'title' => 'Surat Undangan Rapat',
                'tracking_number' => 'TEST-RESI-001',
                'notes' => 'Titipkan di resepsionis lantai 1.',
            ])
            ->assertRedirect(route('operator.incoming-items.create'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('incoming_items', [
            'sender_name' => 'PT Pos Indonesia',
            'employee_nipeg' => $employee->nipeg,
            'item_type' => 'letter',
            'category' => 'official',
            'status' => 'pending',
            'tracking_number' => 'TEST-RESI-001',
            'notes' => 'Titipkan di resepsionis lantai 1.',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'incoming_item.created',
            'user_id' => $operator->id,
        ]);

        $this->assertNotNull(
            IncomingItem::where('tracking_number', 'TEST-RESI-001')
                ->value('reference_no')
        );

        Mail::assertSent(
            IncomingItemReceivedMail::class,
            fn (IncomingItemReceivedMail $mail): bool =>
                $mail->hasTo($employee->email)
        );
    }

    public function test_operator_can_record_incoming_package_for_tenant(): void
    {
        Mail::fake();

        $operator = $this->createUser();
        $tenant = $this->createTenant();

        $this->actingAs($operator)
            ->post(route('operator.incoming-items.store'), [
                'arrived_at' => now()->format('Y-m-d\TH:i'),
                'sender_name' => 'JNE Express',
                'recipient_type' => 'tenant',
                'tenant_id' => $tenant->id,
                'item_type' => 'package',
                'category' => 'non_official',
                'title' => 'Paket Perlengkapan',
                'tracking_number' => '',
            ])
            ->assertRedirect(route('operator.incoming-items.create'));

        $this->assertDatabaseHas('incoming_items', [
            'sender_name' => 'JNE Express',
            'tenant_id' => $tenant->id,
            'recipient_name_snapshot' => 'Tenant Pengujian',
            'item_type' => 'package',
            'category' => 'non_official',
            'status' => 'pending',
            'tracking_number' => null,
        ]);

        Mail::assertSent(
            IncomingItemReceivedMail::class,
            fn (IncomingItemReceivedMail $mail): bool =>
                $mail->hasTo('pic@example.test')
        );
    }

    public function test_incoming_item_email_is_queued_and_failure_is_logged(): void
    {
        Queue::fake();

        $operator = $this->createUser();
        $employee = $this->createEmployee();

        $this->actingAs($operator)
            ->post(route('operator.incoming-items.store'), [
                'arrived_at' => now()->format('Y-m-d\TH:i'),
                'sender_name' => 'PT Pos Indonesia',
                'recipient_type' => 'employee',
                'employee_nipeg' => $employee->nipeg,
                'item_type' => 'letter',
                'category' => 'official',
                'title' => 'Surat Pengujian SMTP',
            ])
            ->assertRedirect(route('operator.incoming-items.create'))
            ->assertSessionHas('status')
            ->assertSessionMissing('mail_warning');

        $item = IncomingItem::where('title', 'Surat Pengujian SMTP')->firstOrFail();

        Queue::assertPushed(
            SendMailNotification::class,
            fn (SendMailNotification $job): bool =>
                $job->incomingItem->id === $item->id
                && $job->recipientEmail === $employee->email
                && $job->event === 'kedatangan'
        );

        (new SendMailNotification(
            incomingItem: $item,
            recipientEmail: $employee->email,
            event: 'kedatangan',
            actorUserId: $operator->id,
            ipAddress: '127.0.0.1',
        ))->failed(new \RuntimeException('SMTP unavailable'));

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'mail.failed',
            'user_id' => $operator->id,
        ]);
    }


    public function test_incoming_item_notes_are_optional_and_limited_to_1000_characters(): void
    {
        $operator = $this->createUser();
        $employee = $this->createEmployee();

        $this->actingAs($operator)
            ->post(route('operator.incoming-items.store'), [
                'arrived_at' => now()->format('Y-m-d\TH:i'),
                'sender_name' => 'PT Pos Indonesia',
                'recipient_type' => 'employee',
                'employee_nipeg' => $employee->nipeg,
                'item_type' => 'letter',
                'category' => 'official',
                'title' => 'Surat dengan catatan terlalu panjang',
                'notes' => str_repeat('a', 1001),
            ])
            ->assertSessionHasErrors(['notes']);

        $this->assertSame(0, IncomingItem::count());
    }

    public function test_incoming_item_requires_sender_and_title(): void
    {
        $operator = $this->createUser();
        $employee = $this->createEmployee();

        $this->actingAs($operator)
            ->post(route('operator.incoming-items.store'), [
                'arrived_at' => now()->format('Y-m-d\TH:i'),
                'recipient_type' => 'employee',
                'employee_nipeg' => $employee->nipeg,
                'item_type' => 'letter',
                'category' => 'official',
            ])
            ->assertSessionHasErrors(['sender_name', 'title']);

        $this->assertSame(0, IncomingItem::count());
    }

    public function test_operator_is_warned_when_recipient_has_no_email(): void
    {
        Mail::fake();

        $operator = $this->createUser();
        $employee = $this->createEmployee();
        $employee->update(['email' => null]);

        $this->actingAs($operator)
            ->post(route('operator.incoming-items.store'), [
                'arrived_at' => now()->format('Y-m-d\TH:i'),
                'sender_name' => 'PT Pos Indonesia',
                'recipient_type' => 'employee',
                'employee_nipeg' => $employee->nipeg,
                'item_type' => 'letter',
                'category' => 'official',
                'title' => 'Surat Tanpa Email',
            ])
            ->assertSessionHas('status')
            ->assertSessionHas('mail_warning');

        Mail::assertNothingSent();

        $this->assertDatabaseHas('activity_logs', ['action' => 'mail.missing_recipient']);
    }

    public function test_no_warning_is_shown_when_email_is_sent(): void
    {
        Mail::fake();

        $operator = $this->createUser();
        $employee = $this->createEmployee();

        $this->actingAs($operator)
            ->post(route('operator.incoming-items.store'), [
                'arrived_at' => now()->format('Y-m-d\TH:i'),
                'sender_name' => 'PT Pos Indonesia',
                'recipient_type' => 'employee',
                'employee_nipeg' => $employee->nipeg,
                'item_type' => 'letter',
                'category' => 'official',
                'title' => 'Surat Dengan Email',
            ])
            ->assertSessionHas('status')
            ->assertSessionMissing('mail_warning');

        Mail::assertSent(IncomingItemReceivedMail::class);
    }
}
