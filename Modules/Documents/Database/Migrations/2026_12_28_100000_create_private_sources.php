<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doc_sources', function (Blueprint $t) {
            $t->id();
            $t->foreignId('owner_id')->constrained('users');
            $t->string('scope_key', 64);
            $t->unsignedInteger('latest');
            $t->timestamp('revoked_at')->nullable();
            $t->uuid('revoke_key')->nullable();
            $t->string('reason', 200)->nullable();
            $t->index(['owner_id', 'scope_key']);
        });
        Schema::create('doc_source_versions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('document_id')->constrained('doc_sources');
            $t->unsignedInteger('revision');
            $t->foreignId('actor_id')->constrained('users');
            $t->uuid('request_key');
            $t->char('fingerprint', 64);
            $t->string('filename', 160);
            $t->string('mime', 64);
            $t->unsignedInteger('bytes');
            $t->char('checksum', 64);
            $t->longText('payload');
            $t->timestamp('created_at')->useCurrent();
            $t->unique(['document_id', 'revision']);
            $t->unique(['actor_id', 'request_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doc_source_versions');
        Schema::dropIfExists('doc_sources');
    }
};
