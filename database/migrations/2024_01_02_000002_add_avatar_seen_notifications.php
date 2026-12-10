<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $t) {
            $t->string('avatar')->nullable()->after('birthday');
        });

        // 1-to-1: the moment the other person opened the message
        Schema::table('chat_messages', function (Blueprint $t) {
            $t->timestamp('read_at')->nullable()->after('body');
            $t->index(['user_id', 'read_at']);
        });

        // Group: which member has seen which message
        Schema::create('message_reads', function (Blueprint $t) {
            $t->id();
            $t->foreignId('message_id')->constrained('messages')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['message_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_reads');
        Schema::table('chat_messages', function (Blueprint $t) {
            $t->dropIndex(['user_id', 'read_at']);
            $t->dropColumn('read_at');
        });
        Schema::table('profiles', function (Blueprint $t) { $t->dropColumn('avatar'); });
    }
};
