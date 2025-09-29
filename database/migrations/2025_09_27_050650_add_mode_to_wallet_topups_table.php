<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_topups', function (Blueprint $table) {
            if (!Schema::hasColumn('wallet_topups', 'mode')) {
                $table->string('mode', 50)->default('bank_transfer')->after('currency');
                $table->index('mode');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wallet_topups', function (Blueprint $table) {
            if (Schema::hasColumn('wallet_topups', 'mode')) {
                $table->dropIndex(['mode']);
                $table->dropColumn('mode');
            }
        });
    }
};
