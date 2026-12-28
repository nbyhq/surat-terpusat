<?php

namespace Tests\Feature;

use App\Jobs\SendMailNotification;
use App\Mail\PickupCompletedMail;
use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\HandoverBatch;
use App\Models\IncomingItem;
use App\Models\OfficeBoy;
use App\Models\PickupRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PickupTest extends TestCase
{
    use RefreshDatabase;

    private function createOperator(): User
    {
        return User::create([
            'name' => 'Operator Pengujian',
            'username' => 'operator',
            'email' => 'operator@example.test',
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

    private function createIncomingItem(): IncomingItem
    {
        $employee = $this->createEmployee();

        return IncomingItem::create([
            'reference_no' => 'ST-TEST-000001',
            'arrived_at' => now(),
            'sender_name' => 'JNE Express',
            'recipient_type' => 'employee',
            'employee_nipeg' => $employee->nipeg,
            'recipient_name_snapshot' => $employee->name,
            'recipient_email_snapshot' => $employee->email,
            'unit_name' => $employee->division,
            'item_type' => 'package',
            'category' => 'official',
            'title' => 'Paket Pengujian',
            'tracking_number' => 'RESI-TEST-001',
            'status' => 'pending',
        ]);
    }

    private function createOfficeBoy(): OfficeBoy
    {
        return OfficeBoy::create([
            'name' => 'OB Pengujian',
            'unit' => 'Gedung Pengujian',
            'is_active' => true,
        ]);
    }

    private function createPhoto(): UploadedFile
    {
        return UploadedFile::fake()->image('bukti-serah-terima.jpg');
    }

    public function test_guest_cannot_access_handover_pages(): void
    {
        $incomingItem = $this->createIncomingItem();

        $this->get(route('operator.handovers.index'))
            ->assertRedirect(route('login'));

        $this->get(route('operator.handovers.show', $incomingItem))
            ->assertRedirect(route('login'));
    }

    public function test_operator_can_open_handover_pages(): void
    {
        $operator = $this->createOperator();
        $incomingItem = $this->createIncomingItem();

        $this->actingAs($operator)
            ->get(route('operator.handovers.index'))
            ->assertRedirect(route('operator.incoming-items.index'));

        $this->actingAs($operator)
            ->get(route('operator.handovers.show', $incomingItem))
            ->assertOk()
            ->assertSee('Pegawai Pengujian');
    }

    public function test_operator_can_complete_pickup_by_recipient(): void
    {
        Mail::fake();
        Storage::fake('local');

        $operator = $this->createOperator();
        $incomingItem = $this->createIncomingItem();

        $this->actingAs($operator)
            ->post(route('operator.handovers.store', $incomingItem), [
                'actual_picker_type' => 'recipient',
                'photo' => $this->createPhoto(),
            ])
            ->assertRedirect(route('operator.incoming-items.index', ['status' => 'picked_up']))
            ->assertSessionHas('success');

        Mail::assertSent(
            PickupCompletedMail::class,
            fn (PickupCompletedMail $mail): bool =>
                $mail->hasTo('pegawai@example.test')
        );

        $incomingItem->refresh();

        $this->assertSame('picked_up', $incomingItem->status);

        $pickupRecord = PickupRecord::where(
            'incoming_item_id',
            $incomingItem->id
        )->firstOrFail();

        $this->assertSame(
            'Pegawai Pengujian',
            $pickupRecord->actual_picker_name
        );

        $this->assertSame('recipient', $pickupRecord->actual_picker_type);
        $this->assertSame($operator->id, $pickupRecord->processed_by_user_id);
        $this->assertNotNull($pickupRecord->picked_up_at);
        $this->assertFalse($pickupRecord->is_legacy_record);

        Storage::disk('local')->assertExists($pickupRecord->photo_path);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'pickup.completed',
            'user_id' => $operator->id,
        ]);

        // Foto bukti dapat diakses melalui endpoint privat setelah login.
        $this->get(route('operator.pickup-records.photo', $pickupRecord))
            ->assertOk();
    }

    public function test_operator_can_complete_pickup_by_office_boy(): void
    {
        Storage::fake('local');

        $operator = $this->createOperator();
        $incomingItem = $this->createIncomingItem();
        $officeBoy = $this->createOfficeBoy();

        $this->actingAs($operator)
            ->post(route('operator.handovers.store', $incomingItem), [
                'actual_picker_type' => 'office_boy',
                'office_boy_id' => $officeBoy->id,
                'photo' => $this->createPhoto(),
            ])
            ->assertRedirect(route('operator.incoming-items.index', ['status' => 'picked_up']))
            ->assertSessionHas('success');

        $pickupRecord = PickupRecord::where(
            'incoming_item_id',
            $incomingItem->id
        )->firstOrFail();

        $this->assertSame('OB Pengujian', $pickupRecord->actual_picker_name);
        $this->assertSame('office_boy', $pickupRecord->actual_picker_type);
        $this->assertSame($officeBoy->id, $pickupRecord->office_boy_id);

        $this->assertDatabaseHas('incoming_items', [
            'id' => $incomingItem->id,
            'status' => 'picked_up',
        ]);

        Storage::disk('local')->assertExists($pickupRecord->photo_path);
    }

    public function test_operator_can_complete_pickup_by_other_person(): void
    {
        Storage::fake('local');

        $operator = $this->createOperator();
        $incomingItem = $this->createIncomingItem();

        $this->actingAs($operator)
            ->post(route('operator.handovers.store', $incomingItem), [
                'actual_picker_type' => 'other',
                'other_picker_name' => 'Budi Santoso',
                'photo' => $this->createPhoto(),
            ])
            ->assertRedirect(route('operator.incoming-items.index', ['status' => 'picked_up']))
            ->assertSessionHas('success');

        $pickupRecord = PickupRecord::where(
            'incoming_item_id',
            $incomingItem->id
        )->firstOrFail();

        $this->assertSame('Budi Santoso', $pickupRecord->actual_picker_name);
        $this->assertSame('other', $pickupRecord->actual_picker_type);

        $this->assertDatabaseHas('incoming_items', [
            'id' => $incomingItem->id,
            'status' => 'picked_up',
        ]);

        Storage::disk('local')->assertExists($pickupRecord->photo_path);
    }

    public function test_pickup_email_is_queued_and_failure_is_logged(): void
    {
        Queue::fake();
        Storage::fake('local');

        $operator = $this->createOperator();
        $incomingItem = $this->createIncomingItem();

        $this->actingAs($operator)
            ->post(route('operator.handovers.store', $incomingItem), [
                'actual_picker_type' => 'recipient',
                'photo' => $this->createPhoto(),
            ])
            ->assertRedirect(route('operator.incoming-items.index', ['status' => 'picked_up']))
            ->assertSessionHas('success')
            ->assertSessionMissing('mail_warning');

        $pickupRecord = PickupRecord::where('incoming_item_id', $incomingItem->id)->firstOrFail();

        Queue::assertPushed(
            SendMailNotification::class,
            fn (SendMailNotification $job): bool =>
                $job->incomingItem->id === $incomingItem->id
                && $job->pickupRecord?->id === $pickupRecord->id
                && $job->event === 'serah terima'
        );

        (new SendMailNotification(
            incomingItem: $incomingItem,
            recipientEmail: 'pegawai@example.test',
            event: 'serah terima',
            pickupRecord: $pickupRecord,
            actorUserId: $operator->id,
            ipAddress: '127.0.0.1',
        ))->failed(new \RuntimeException('SMTP unavailable'));

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'mail.failed',
            'user_id' => $operator->id,
        ]);
    }


    public function test_pickup_requires_verification_photo(): void
    {
        $operator = $this->createOperator();
        $incomingItem = $this->createIncomingItem();

        $this->actingAs($operator)
            ->post(route('operator.handovers.store', $incomingItem), [
                'actual_picker_type' => 'recipient',
            ])
            ->assertSessionHasErrors(['photo']);

        $this->assertDatabaseHas('incoming_items', [
            'id' => $incomingItem->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseMissing('pickup_records', [
            'incoming_item_id' => $incomingItem->id,
        ]);
    }

    public function test_office_boy_pickup_requires_valid_office_boy(): void
    {
        $operator = $this->createOperator();
        $incomingItem = $this->createIncomingItem();

        $this->actingAs($operator)
            ->post(route('operator.handovers.store', $incomingItem), [
                'actual_picker_type' => 'office_boy',
                'photo' => $this->createPhoto(),
            ])
            ->assertSessionHasErrors(['office_boy_id']);

        $this->assertDatabaseHas('incoming_items', [
            'id' => $incomingItem->id,
            'status' => 'pending',
        ]);

        $this->assertDatabaseMissing('pickup_records', [
            'incoming_item_id' => $incomingItem->id,
        ]);
    }

    public function test_operator_can_complete_multiple_pending_items_for_one_office_boy_with_one_shared_photo(): void
    {
        Mail::fake();
        Storage::fake('local');

        $operator = $this->createOperator();
        $officeBoy = $this->createOfficeBoy();

        $firstItem = $this->createIncomingItem();

        // Kiriman kedua menggunakan penerima yang sama, tetapi transaksi berbeda.
        $secondItem = IncomingItem::create([
            'reference_no' => 'ST-TEST-000002',
            'arrived_at' => now(),
            'sender_name' => 'JNE Express',
            'recipient_type' => 'employee',
            'employee_nipeg' => $firstItem->employee_nipeg,
            'recipient_name_snapshot' => $firstItem->recipient_name_snapshot,
            'recipient_email_snapshot' => $firstItem->recipient_email_snapshot,
            'unit_name' => $firstItem->unit_name,
            'item_type' => 'package',
            'category' => 'official',
            'title' => 'Paket Pengujian Kedua',
            'tracking_number' => 'RESI-TEST-002',
            'status' => 'pending',
        ]);

        $ids = [$firstItem->id, $secondItem->id];

        $this->actingAs($operator)
            ->get(route('operator.handovers.bulk.create', [
                'incoming_item_ids' => $ids,
            ]))
            ->assertOk()
            ->assertSee('Serah Terima Massal')
            ->assertSee('Paket Pengujian Kedua')
            ->assertSee('Penerima Sendiri')
            ->assertSee('Office Boy')
            ->assertSee('Orang Lain / Perwakilan');

        $this->actingAs($operator)
            ->post(route('operator.handovers.bulk.store'), [
                'incoming_item_ids' => $ids,
                'actual_picker_type' => 'office_boy',
                'office_boy_id' => $officeBoy->id,
                'photo' => $this->createPhoto(),
                'notes' => 'Pengambilan beberapa paket sekaligus.',
            ])
            ->assertRedirect(route('operator.incoming-items.index', [
                'status' => 'picked_up',
            ]))
            ->assertSessionHas('success');

        $batch = HandoverBatch::query()->firstOrFail();

        $this->assertSame($officeBoy->id, $batch->office_boy_id);
        $this->assertSame($operator->id, $batch->processed_by_user_id);

        Storage::disk('local')->assertExists($batch->photo_path);

        $this->assertCount(
            1,
            Storage::disk('local')->allFiles('pickup-proofs/batches')
        );

        $pickupRecords = PickupRecord::query()
            ->whereIn('incoming_item_id', $ids)
            ->orderBy('incoming_item_id')
            ->get();

        $this->assertCount(2, $pickupRecords);

        foreach ($pickupRecords as $pickupRecord) {
            $this->assertSame($batch->id, $pickupRecord->handover_batch_id);
            $this->assertSame('office_boy', $pickupRecord->actual_picker_type);
            $this->assertSame($officeBoy->id, $pickupRecord->office_boy_id);

            // Foto tersimpan pada batch, bukan diduplikasi di setiap record.
            $this->assertNull($pickupRecord->photo_path);
        }

        foreach ($ids as $id) {
            $this->assertDatabaseHas('incoming_items', [
                'id' => $id,
                'status' => 'picked_up',
            ]);
        }

        // Endpoint foto lama tetap dapat menampilkan foto yang berasal dari batch.
        $this->actingAs($operator)
            ->get(route('operator.pickup-records.photo', $pickupRecords->first()))
            ->assertOk();
    }

}
