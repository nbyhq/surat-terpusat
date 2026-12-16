<?php

namespace Tests\Feature;

use App\Models\IncomingItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IncomingItemStatsTest extends TestCase
{
    use RefreshDatabase;

    private function makeItem(array $override = []): IncomingItem
    {
        return IncomingItem::create(array_merge([
            'arrived_at' => now(),
            'sender_name' => 'Pengirim',
            'recipient_type' => 'legacy_unresolved',
            'item_type' => 'letter',
            'category' => 'official',
            'title' => 'Judul',
            'status' => 'pending',
        ], $override));
    }

    public function test_overview_stats_are_zero_when_there_is_no_data(): void
    {
        $this->assertSame([
            'total' => 0,
            'pending' => 0,
            'picked_up' => 0,
            'today' => 0,
            'letters' => 0,
            'packages' => 0,
            'official' => 0,
            'non_official' => 0,
        ], IncomingItem::overviewStats());
    }

    public function test_overview_stats_match_the_individual_count_queries(): void
    {
        $this->makeItem(['status' => 'pending', 'item_type' => 'letter', 'arrived_at' => now()]);
        $this->makeItem(['status' => 'pending', 'item_type' => 'package', 'category' => 'non_official', 'arrived_at' => now()->subDay()]);
        $this->makeItem(['status' => 'picked_up', 'item_type' => 'letter', 'arrived_at' => now()->startOfDay()]);
        $this->makeItem(['status' => 'picked_up', 'item_type' => 'package', 'category' => 'non_official', 'arrived_at' => now()->endOfDay()]);
        // Tepat di awal hari berikutnya: bukan "hari ini".
        $this->makeItem(['status' => 'pending', 'item_type' => 'letter', 'arrived_at' => now()->addDay()->startOfDay()]);
        // Item yang dihapus (soft delete) tidak boleh dihitung.
        $this->makeItem(['status' => 'pending', 'item_type' => 'package', 'category' => 'non_official', 'arrived_at' => now()])->delete();

        $stats = IncomingItem::overviewStats();

        // Hasil harus sama dengan query COUNT terpisah yang dipakai sebelumnya.
        $this->assertSame(IncomingItem::count(), $stats['total']);
        $this->assertSame(IncomingItem::where('status', 'pending')->count(), $stats['pending']);
        $this->assertSame(IncomingItem::where('status', 'picked_up')->count(), $stats['picked_up']);
        $this->assertSame(IncomingItem::whereDate('arrived_at', today())->count(), $stats['today']);
        $this->assertSame(IncomingItem::where('item_type', 'letter')->count(), $stats['letters']);
        $this->assertSame(IncomingItem::where('item_type', 'package')->count(), $stats['packages']);
        $this->assertSame(IncomingItem::where('category', 'official')->count(), $stats['official']);
        $this->assertSame(IncomingItem::where('category', 'non_official')->count(), $stats['non_official']);

        // Dan sesuai hitungan manual.
        $this->assertSame(5, $stats['total']);
        $this->assertSame(3, $stats['pending']);
        $this->assertSame(2, $stats['picked_up']);
        $this->assertSame(3, $stats['today']);
        $this->assertSame(3, $stats['letters']);
        $this->assertSame(2, $stats['packages']);
        $this->assertSame(3, $stats['official']);
        $this->assertSame(2, $stats['non_official']);
    }

    public function test_overview_stats_use_a_single_query(): void
    {
        $this->makeItem();

        DB::enableQueryLog();
        IncomingItem::overviewStats();

        $this->assertCount(1, DB::getQueryLog());
    }
}
