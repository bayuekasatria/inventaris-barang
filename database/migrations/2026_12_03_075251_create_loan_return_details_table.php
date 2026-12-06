
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_return_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_return_id')
                ->constrained('loan_returns')
                ->cascadeOnDelete();

            $table->foreignId('loan_detail_id')
                ->constrained('loan_details')
                ->restrictOnDelete();

            $table->unsignedInteger('quantity');

            $table->enum('condition', [
                'baik',
                'rusak_ringan',
                'rusak_berat',
                'hilang'
            ])->default('baik');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_return_details');
    }
};
