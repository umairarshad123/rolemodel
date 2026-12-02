<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tracking_events')) {
            Schema::create('tracking_events', function (Blueprint $table) {
                $table->id();
                $table->string('event_id', 100)->unique();
                $table->string('event_name', 50)->index();
                $table->string('source', 20);
                $table->decimal('value', 12, 2)->nullable();
                $table->string('currency', 3)->nullable();
                $table->text('params')->nullable();
                $table->text('attribution')->nullable();
                $table->char('contact_hash', 64)->nullable()->index();
                $table->string('meta_status', 40)->index();
                $table->text('meta_payload')->nullable();
                $table->text('meta_response')->nullable();
                $table->timestamp('meta_sent_at')->nullable();
                $table->dateTime('occurred_at')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('tracking_contacts')) {
            Schema::create('tracking_contacts', function (Blueprint $table) {
                $table->id();
                $table->char('contact_hash', 64)->unique();
                $table->boolean('consent')->default(false);
                $table->text('context')->nullable();
                $table->text('attribution')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('queue')->index();
                $table->longText('payload');
                $table->unsignedTinyInteger('attempts');
                $table->unsignedInteger('reserved_at')->nullable();
                $table->unsignedInteger('available_at');
                $table->unsignedInteger('created_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
        Schema::dropIfExists('tracking_contacts');
        Schema::dropIfExists('jobs');
    }
};
