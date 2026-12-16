<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\IncomingItem;
use App\Models\PickupRecord;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class IncomingItemDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException(
                'Seeder transaksi demo hanya boleh dijalankan di local atau testing.'
            );
        }

        $operator = User::where('username', 'operator')->firstOrFail();

        $employeeOne = Employee::where('nipeg', 'DEV000001')->firstOrFail();
        $employeeTwo = Employee::where('nipeg', 'DEV000002')->firstOrFail();

        $tenantOne = Tenant::where('name', 'Tenant Demo A')->firstOrFail();
        $tenantTwo = Tenant::where('name', 'Tenant Demo B')->firstOrFail();

        $items = [
            [
                'reference_no' => 'DEMO-ST-0001',
                'days_ago' => 0,
                'hours_ago' => 2,
                'sender_name' => 'PT Pos Indonesia',
                'recipient_type' => 'employee',
                'employee' => $employeeOne,
                'title' => 'Surat Undangan Rapat Koordinasi',
                'tracking_number' => 'RESI-DEMO-001',
                'item_type' => 'letter',
                'category' => 'official',
                'status' => 'pending',
            ],
            [
                'reference_no' => 'DEMO-ST-0002',
                'days_ago' => 0,
                'hours_ago' => 4,
                'sender_name' => 'JNE Express',
                'recipient_type' => 'employee',
                'employee' => $employeeTwo,
                'title' => 'Paket Perlengkapan Pribadi',
                'tracking_number' => 'RESI-DEMO-002',
                'item_type' => 'package',
                'category' => 'non_official',
                'status' => 'pending',
            ],
            [
                'reference_no' => 'DEMO-ST-0003',
                'days_ago' => 1,
                'hours_ago' => 3,
                'sender_name' => 'Kantor Pusat',
                'recipient_type' => 'tenant',
                'tenant' => $tenantOne,
                'title' => 'Surat Pemberitahuan Operasional',
                'tracking_number' => 'RESI-DEMO-003',
                'item_type' => 'letter',
                'category' => 'official',
                'status' => 'pending',
            ],
            [
                'reference_no' => 'DEMO-ST-0004',
                'days_ago' => 2,
                'hours_ago' => 1,
                'sender_name' => 'SiCepat Express',
                'recipient_type' => 'tenant',
                'tenant' => $tenantTwo,
                'title' => 'Paket Perlengkapan Kantor',
                'tracking_number' => 'RESI-DEMO-004',
                'item_type' => 'package',
                'category' => 'official',
                'status' => 'pending',
            ],
            [
                'reference_no' => 'DEMO-ST-0005',
                'days_ago' => 3,
                'hours_ago' => 2,
                'sender_name' => 'Tokopedia',
                'recipient_type' => 'employee',
                'employee' => $employeeOne,
                'title' => 'Paket Belanja Pribadi',
                'tracking_number' => 'RESI-DEMO-005',
                'item_type' => 'package',
                'category' => 'non_official',
                'status' => 'picked_up',
                'actual_picker_name' => 'Penerima Demo',
            ],
            [
                'reference_no' => 'DEMO-ST-0006',
                'days_ago' => 4,
                'hours_ago' => 1,
                'sender_name' => 'PT Pengiriman Nasional',
                'recipient_type' => 'tenant',
                'tenant' => $tenantOne,
                'title' => 'Surat Konfirmasi Kerja Sama',
                'tracking_number' => 'RESI-DEMO-006',
                'item_type' => 'letter',
                'category' => 'non_official',
                'status' => 'picked_up',
                'actual_picker_name' => 'Perwakilan Tenant Demo',
            ],
            [
                'reference_no' => 'DEMO-ST-0007',
                'days_ago' => 1,
                'hours_ago' => 5,
                'sender_name' => 'DHL Express',
                'recipient_type' => 'employee',
                'employee' => $employeeTwo,
                'title' => 'Paket Dokumen Perusahaan',
                'tracking_number' => 'RESI-DEMO-007',
                'item_type' => 'package',
                'category' => 'official',
                'status' => 'pending',
            ],
            [
                'reference_no' => 'DEMO-ST-0008',
                'days_ago' => 5,
                'hours_ago' => 2,
                'sender_name' => 'Kantor Cabang',
                'recipient_type' => 'tenant',
                'tenant' => $tenantTwo,
                'title' => 'Surat Informasi Umum',
                'tracking_number' => 'RESI-DEMO-008',
                'item_type' => 'letter',
                'category' => 'non_official',
                'status' => 'pending',
            ],
        ];

        DB::transaction(function () use ($items, $operator) {
            foreach ($items as $row) {
                $arrivedAt = now()
                    ->subDays($row['days_ago'])
                    ->subHours($row['hours_ago']);

                $employee = $row['employee'] ?? null;
                $tenant = $row['tenant'] ?? null;

                $recipientName = $employee?->name ?? $tenant?->name;
                $recipientEmail = $employee?->email ?? $tenant?->pic_email;

                $item = IncomingItem::updateOrCreate(
                    ['reference_no' => $row['reference_no']],
                    [
                        'arrived_at' => $arrivedAt,
                        'sender_name' => $row['sender_name'],
                        'recipient_type' => $row['recipient_type'],
                        'employee_nipeg' => $employee?->nipeg,
                        'tenant_id' => $tenant?->id,
                        'recipient_name_snapshot' => $recipientName,
                        'recipient_email_snapshot' => $recipientEmail,
                        'unit_name' => $employee?->division ?? $tenant?->location,
                        'item_type' => $row['item_type'],
                        'category' => $row['category'],
                        'title' => $row['title'],
                        'tracking_number' => $row['tracking_number'],
                        'status' => $row['status'],
                        'created_by_user_id' => $operator->id,
                        'recorded_at' => $arrivedAt->copy()->addMinutes(5),
                    ]
                );

                if ($row['status'] === 'picked_up') {
                    PickupRecord::updateOrCreate(
                        ['incoming_item_id' => $item->id],
                        [
                            'actual_picker_name' => $row['actual_picker_name'],
                            'processed_by_user_id' => null,
                            'photo_path' => null,
                            'picked_up_at' => $arrivedAt->copy()->addHours(2),
                            'notes' => 'Data historis simulasi untuk pengujian dashboard. Bukan bukti foto serah terima aplikasi baru.',
                            'is_legacy_record' => true,
                        ]
                    );
                } else {
                    PickupRecord::where('incoming_item_id', $item->id)->delete();
                }
            }
        });

        $this->command?->info('8 transaksi demo berhasil disiapkan.');
    }
}
