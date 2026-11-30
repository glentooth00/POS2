
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add missing customer reference.
        if (!Schema::hasColumn('sales', 'customer_id')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->foreignId('customer_id')
                    ->nullable()
                    ->constrained('customers')
                    ->nullOnDelete();
            });
        }

        // Add receipt number.
        if (!Schema::hasColumn('sales', 'receipt_no')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->string('receipt_no', 50)->nullable();
            });
        }

        // Add cashier reference.
        if (!Schema::hasColumn('sales', 'cashier_id')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->foreignId('cashier_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        // Add financial columns.
        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'subtotal')) {
                $table->decimal('subtotal', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('sales', 'discount')) {
                $table->decimal('discount', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('sales', 'total_amount')) {
                $table->decimal('total_amount', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('sales', 'amount_paid')) {
                $table->decimal('amount_paid', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('sales', 'change_amount')) {
                $table->decimal('change_amount', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('sales', 'payment_method')) {
                $table->string('payment_method', 30)->default('cash');
            }

            if (!Schema::hasColumn('sales', 'status')) {
                $table->string('status', 30)->default('completed');
            }
        });

        // Assign receipt numbers to any existing records.
        DB::table('sales')
            ->whereNull('receipt_no')
            ->update([
                'receipt_no' => DB::raw("CONCAT('OLD-', id)")
            ]);

        // Make receipt numbers required and unique.
        $indexes = collect(DB::select("SHOW INDEX FROM sales"))
            ->pluck('Key_name')
            ->unique()
            ->all();

        DB::statement("
            ALTER TABLE sales
            MODIFY receipt_no VARCHAR(50) NOT NULL
        ");

        if (!in_array('sales_receipt_no_unique', $indexes)) {
            Schema::table('sales', function (Blueprint $table) {
                $table->unique('receipt_no', 'sales_receipt_no_unique');
            });
        }
    }

    public function down(): void
    {
        // Intentionally preserve sales records and their schema.
        // This migration is a data-preserving repair of an existing table.
    }
};
