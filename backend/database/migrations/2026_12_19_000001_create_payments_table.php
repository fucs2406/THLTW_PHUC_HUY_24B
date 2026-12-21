<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table): void {
                $table->string('payment_method', 30)->default('momo')->change();

                if (! Schema::hasColumn('orders', 'payment_status')) {
                    $table->string('payment_status', 20)->default('unpaid')->after('payment_method');
                }

                if (! Schema::hasColumn('orders', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable()->after('payment_status');
                }
            });
        }

        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('order_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('payment_method', 30);
                $table->string('provider', 30);
                $table->string('transaction_code', 100)->unique();
                $table->string('gateway_order_id', 120)->nullable()->index();
                $table->string('gateway_transaction_id', 120)->nullable();
                $table->decimal('amount', 15, 2);
                $table->string('currency', 10)->default('VND');
                $table->decimal('gateway_amount', 15, 2)->nullable();
                $table->string('status', 20)->default('pending');
                $table->text('pay_url')->nullable();
                $table->text('qr_code_url')->nullable();
                $table->json('request_payload')->nullable();
                $table->json('response_payload')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table): void {
                if (Schema::hasColumn('orders', 'paid_at')) {
                    $table->dropColumn('paid_at');
                }

                if (Schema::hasColumn('orders', 'payment_status')) {
                    $table->dropColumn('payment_status');
                }
            });
        }
    }
};
