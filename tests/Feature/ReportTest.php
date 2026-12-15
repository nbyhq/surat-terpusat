<?php

namespace Tests\Feature;

use App\Models\IncomingItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_pages_and_export(): void
    {
        $this->withoutExceptionHandling();
        $this->withoutVite();

        foreach (['2026-01-05', '2026-01-31 15:00:00', '2026-02-01'] as $date) {
            IncomingItem::create([
                'arrived_at' => $date, 'sender_name' => 'A', 'recipient_type' => 'legacy_unresolved',
                'unit_name' => 'Keuangan', 'item_type' => 'letter', 'category' => 'official', 'title' => 'T',
            ]);
        }

        $this->actingAs(User::factory()->create(['username' => 'op']));
        $period = ['from' => '2026-01-01', 'to' => '2026-01-31'];

        foreach (['index', 'documents', 'units'] as $page) {
            $this->get(route('operator.reports.'.$page, $period))->assertOk()->assertViewHas('total', 2);
        }

        $this->get(route('operator.reports.preview', $period))->assertOk()->assertSee('Keuangan');
        $this->get(route('operator.reports.export', $period))->assertOk()->streamedContent();
    }
}
