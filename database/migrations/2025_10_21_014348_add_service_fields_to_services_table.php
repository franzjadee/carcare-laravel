<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('performed_by')->nullable()->after('service_name');
            $table->decimal('materials', 10, 2)->default(0)->after('performed_by');
            $table->decimal('labor', 10, 2)->default(0)->after('materials');
            $table->decimal('other_cost', 10, 2)->default(0)->after('labor');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['performed_by', 'materials', 'labor', 'other_cost']);
        });
    }
};
