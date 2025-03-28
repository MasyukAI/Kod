<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('action_types', function (Blueprint $table): void {
            $table->id();
            $table->string('key');
            $table->string('protocol')->nullable();
            $table->string('action');
            $table->unsignedSmallInteger('sort')->nullable();
            $table->timestampsTz();
        });

        DB::table('action_types')->insert([
            ['key' => 'url', 'protocol' => 'http://', 'action' => 'Open URL', 'sort' => 2],
            ['key' => 'url', 'protocol' => 'https://', 'action' => 'Open Secure URL', 'sort' => 1],
            ['key' => 'modal', 'protocol' => 'filament-message', 'action' => 'Display Message', 'sort' => 9],
            ['key' => 'url', 'protocol' => 'facetime:', 'action' => 'Connect with FaceTime', 'sort' => 8],
            ['key' => 'url', 'protocol' => 'whatsapp:', 'action' => 'Connect with WhatsApp', 'sort' => 3],
            ['key' => 'url', 'protocol' => 'tel:', 'action' => 'Make Call', 'sort' => 6],
            ['key' => 'url', 'protocol' => 'email:', 'action' => 'Compose Email', 'sort' => 7],
            ['key' => 'url', 'protocol' => 'imessage:', 'action' => 'Connect with iMessage', 'sort' => 5],
            ['key' => 'url', 'protocol' => 'sms:', 'action' => 'Send SMS', 'sort' => 4],
        ]);
    }
};
