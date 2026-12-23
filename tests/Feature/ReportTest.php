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

        private function makeItems(int $count, string $date = '2026-01-10'): void
    {
        for ($i = 0; $i < $count; $i++) {
            IncomingItem::create([
                'arrived_at' => $date, 'sender_name' => 'A', 'recipient_type' => 'legacy_unresolved',
                'unit_name' => 'Keuangan', 'item_type' => 'letter', 'category' => 'official', 'title' => 'T'.$i,
            ]);
        }
    }

    public function test_start_date_defaults_to_first_day_of_the_end_date_month(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create(['username' => 'op']));

        $this->get(route('operator.reports.index', ['to' => '2026-01-31']))
            ->assertOk()
            ->assertViewHas('from', '2026-01-01');
    }

    public function test_period_with_start_after_end_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['username' => 'op']));

        $this->get(route('operator.reports.index', ['from' => '2026-02-01', 'to' => '2026-01-01']))
            ->assertSessionHasErrors('to');
    }

    public function test_preview_is_paginated(): void
    {
        $this->withoutVite();
        $this->makeItems(60);
        $this->actingAs(User::factory()->create(['username' => 'op']));

        $this->get(route('operator.reports.preview', ['from' => '2026-01-01', 'to' => '2026-01-31']))
            ->assertOk()
            ->assertViewHas('rows', fn ($rows) => $rows->total() === 60 && count($rows->items()) === 50);
    }

    public function test_export_is_logged_and_limited_by_row_count(): void
    {
        $this->makeItems(3);
        $user = User::factory()->create(['username' => 'op']);
        $period = ['from' => '2026-01-01', 'to' => '2026-01-31'];

        $this->actingAs($user)
            ->get(route('operator.reports.export', $period))
            ->assertOk()
            ->streamedContent();

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'report.exported',
            'user_id' => $user->id,
        ]);

        config(['surat.report.max_export_rows' => 2]);

        $this->get(route('operator.reports.export', $period))
            ->assertRedirect(route('operator.reports.preview', $period))
            ->assertSessionHasErrors('period');
    }
}
