
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('borrower_name')->after('user_id');
            $table->string('borrower_identity')->nullable()->after('borrower_name');
            $table->string('borrower_department')->nullable()->after('borrower_identity');
            $table->string('borrower_phone')->nullable()->after('borrower_department');
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn([
                'borrower_name',
                'borrower_identity',
                'borrower_department',
                'borrower_phone',
            ]);
        });
    }
};
