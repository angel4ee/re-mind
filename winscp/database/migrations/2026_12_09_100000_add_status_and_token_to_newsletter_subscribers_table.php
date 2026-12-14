<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->string('status', 20)->default('subscribed')->after('locale')->index();
            $table->string('unsubscribe_token', 64)->nullable()->after('status');
            $table->timestamp('subscribed_at')->nullable()->after('unsubscribe_token');
        });

        DB::table('newsletter_subscribers')->orderBy('id')->each(function ($row) {
            DB::table('newsletter_subscribers')->where('id', $row->id)->update([
                'email' => mb_strtolower($row->email),
                'status' => $row->unsubscribed_at ? 'unsubscribed' : 'subscribed',
                'unsubscribe_token' => Str::random(48),
                'subscribed_at' => $row->created_at,
            ]);
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->unique('unsubscribe_token');
        });
    }

    public function down(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->dropUnique(['unsubscribe_token']);
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'unsubscribe_token', 'subscribed_at']);
        });
    }
};
