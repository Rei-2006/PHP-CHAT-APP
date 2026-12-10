<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->text('bio')->nullable();
            $t->string('phone', 30)->nullable();
            $t->string('location')->nullable();
            $t->date('birthday')->nullable();
            $t->timestamps();
        });

        Schema::create('groups', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('description')->nullable();
            $t->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $t->timestamps();
        });

        Schema::create('group_members', function (Blueprint $t) {
            $t->id();
            $t->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->enum('role', ['admin', 'member'])->default('member');
            $t->timestamps();
            $t->unique(['group_id', 'user_id']);
        });

        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->text('body');
            $t->timestamps();
            $t->index(['group_id', 'id']);
        });

        Schema::create('chat_conversations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_one_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('user_two_id')->constrained('users')->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['user_one_id', 'user_two_id']);
        });

        Schema::create('chat_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('conversation_id')->constrained('chat_conversations')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->text('body');
            $t->timestamps();
            $t->index(['conversation_id', 'id']);
        });
    }

    public function down(): void
    {
        foreach (['chat_messages', 'chat_conversations', 'messages', 'group_members', 'groups', 'profiles'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
