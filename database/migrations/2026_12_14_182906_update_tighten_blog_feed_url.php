<?php

use App\Models\Source;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Source::query()
            ->where('feed_url', 'https://tighten.co/blog/feed.atom')
            ->update(['feed_url' => 'https://tighten.com/insights/feed.atom']);
    }

    public function down(): void
    {
        Source::query()
            ->where('feed_url', 'https://tighten.com/insights/feed.atom')
            ->update(['feed_url' => 'https://tighten.co/blog/feed.atom']);
    }
};
