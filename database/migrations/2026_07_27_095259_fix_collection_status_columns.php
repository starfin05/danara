<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_installments', function (Blueprint $table) {

            if (!Schema::hasColumn('loan_installments', 'collection_status')) {

                $table->enum('collection_status', [
                    'pending',
                    'visited'
                ])
                ->default('pending')
                ->after('status');

            }

            if (!Schema::hasColumn('loan_installments', 'visited_at')) {

                $table->timestamp('visited_at')
                    ->nullable()
                    ->after('collection_status');

            }

        });
    }

    public function down(): void
    {
        Schema::table('loan_installments', function (Blueprint $table) {

            if (Schema::hasColumn('loan_installments','visited_at')) {
                $table->dropColumn('visited_at');
            }

            if (Schema::hasColumn('loan_installments','collection_status')) {
                $table->dropColumn('collection_status');
            }

        });
    }
};