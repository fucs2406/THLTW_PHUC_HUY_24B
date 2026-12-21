<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\Payments\MoMoGateway;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    private User $customer;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->prepareTestingSchema();

        $this->customer = User::create([
            'name'     => 'Khách Hàng Test',
            'email'    => 'customer@test.local',
            'phone'    => '0901234567',
            'address'  => 'Quận 1, TP.HCM',
            'password' => bcrypt('123456'),
            'role'     => 'customer',
            'status'   => 'active',
        ]);

        $this->product = Product::create([
            'category_id' => 1,
            'brand_id'    => 1,
            'name'        => 'Lẩu Thái Hải Sản',
            'slug'        => 'lau-thai-hai-san',
            'sku'         => 'SKU-001',
            'price'       => 250000,
            'sale_price'  => 200000,
            'stock'       => 50,
            'is_featured' => 1,
            'sold_count'  => 0,
            'status'      => 1,
        ]);
    }

    public function test_payment_methods_endpoint_returns_only_momo_with_configured_account(): void
    {
        $response = $this->getJson('/api/payments/methods');

        $response->assertOk()
            ->assertJsonCount(1, 'methods')
            ->assertJsonPath('priority_online', 'momo')
            ->assertJsonPath('methods.0.code', 'momo')
            ->assertJsonPath('methods.0.bank_bin', '971025')
            ->assertJsonPath('methods.0.account_number', '0352599167')
            ->assertJsonPath('methods.0.account_name', 'TRAN DUC HUY');
    }

    public function test_non_momo_payment_methods_are_rejected(): void
    {
        Sanctum::actingAs($this->customer);

        foreach (['cod', 'paypal', 'ocb'] as $unsupportedMethod) {
            $this->postJson('/api/orders', [
                'payment_method' => $unsupportedMethod,
                'items'          => [
                    ['product_id' => $this->product->id, 'quantity' => 1],
                ],
            ])->assertStatus(422);
        }
    }

    public function test_momo_order_creation_live_sandbox_and_ipn_verification(): void
    {
        Http::fake([
            'https://test-payment.momo.vn/*' => Http::response([
                'partnerCode' => 'MOMOBKUN20180529',
                'resultCode'  => 0,
                'message'     => 'Successful.',
                'payUrl'      => 'https://test-payment.momo.vn/v2/gateway/pay?t=sandbox123',
                'qrCodeUrl'   => 'https://test-payment.momo.vn/qr/sandbox123',
            ], 200),
        ]);

        Sanctum::actingAs($this->customer);

        // Mặc định payment_method tự là momo
        $orderRes = $this->postJson('/api/orders', [
            'items' => [
                ['product_id' => $this->product->id, 'quantity' => 1],
            ],
        ]);

        $orderRes->assertCreated()
            ->assertJsonPath('data.payment_method', 'momo')
            ->assertJsonPath('data.payment_status', 'pending')
            ->assertJsonPath('payment.pay_url', 'https://test-payment.momo.vn/v2/gateway/pay?t=sandbox123')
            ->assertJsonPath('payment.response_payload.receiver.account_number', '0352599167')
            ->assertJsonPath('payment.response_payload.receiver.account_name', 'TRAN DUC HUY')
            ->assertJsonPath('payment.response_payload.receiver.bank_bin', '971025');

        $txCode = $orderRes->json('payment.transaction_code');
        $momoGateway = app(MoMoGateway::class);

        $ipnPayload = [
            'partnerCode'  => config('services.momo.partner_code'),
            'orderId'      => $txCode,
            'requestId'    => $txCode . '_REQ',
            'amount'       => 200000,
            'orderInfo'    => 'Thanh toan don hang',
            'orderType'    => 'momo_wallet',
            'transId'      => '2999888777',
            'resultCode'   => 0,
            'message'      => 'Successful.',
            'payType'      => 'qr',
            'responseTime' => '1734570000000',
            'extraData'    => '',
        ];
        $ipnPayload['signature'] = $momoGateway->buildIpnSignature($ipnPayload);

        $this->postJson('/api/payments/momo/ipn', array_merge($ipnPayload, ['signature' => 'bad-sig']))
            ->assertStatus(400);

        $this->postJson('/api/payments/momo/ipn', $ipnPayload)
            ->assertOk()
            ->assertJsonPath('data.status', 'paid')
            ->assertJsonPath('data.gateway_transaction_id', '2999888777')
            ->assertJsonPath('data.order.payment_status', 'paid')
            ->assertJsonPath('data.order.status', Order::STATUS_CONFIRMED);
    }

    public function test_momo_vietqr_fallback_and_sandbox_confirm(): void
    {
        Http::fake([
            'https://test-payment.momo.vn/*' => Http::response(['resultCode' => 99, 'message' => 'Simulated offline'], 500),
        ]);

        Sanctum::actingAs($this->customer);

        $orderRes = $this->postJson('/api/orders', [
            'payment_method' => 'momo',
            'items'          => [
                ['product_id' => $this->product->id, 'quantity' => 1],
            ],
        ])->assertCreated();

        $qrUrl = (string) $orderRes->json('payment.qr_code_url');
        $this->assertStringContainsString('https://img.vietqr.io/image/971025-0352599167-', $qrUrl);

        $txCode = $orderRes->json('payment.transaction_code');

        $this->postJson('/api/payments/momo/sandbox-confirm', [
            'transaction_code' => $txCode,
            'result_code'      => 0,
        ])->assertOk()
            ->assertJsonPath('data.status', 'paid')
            ->assertJsonPath('data.order.payment_status', 'paid')
            ->assertJsonPath('data.order.status', Order::STATUS_CONFIRMED);
    }

    private function prepareTestingSchema(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->string('address')->nullable();
                $table->string('password');
                $table->string('role')->default('customer');
                $table->string('status')->default('active');
                $table->rememberToken();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens', function (Blueprint $table): void {
                $table->id();
                $table->morphs('tokenable');
                $table->text('name');
                $table->string('token', 64)->unique();
                $table->text('abilities')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('category_id');
                $table->unsignedBigInteger('brand_id');
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('sku')->unique();
                $table->decimal('price', 15, 2);
                $table->decimal('sale_price', 15, 2)->nullable();
                $table->integer('stock')->default(0);
                $table->string('image')->nullable();
                $table->text('description')->nullable();
                $table->tinyInteger('is_featured')->default(0);
                $table->integer('sold_count')->default(0);
                $table->tinyInteger('status')->default(1);
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table): void {
                $table->id();
                $table->string('order_code')->unique();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('promotion_id')->nullable();
                $table->string('customer_name');
                $table->string('customer_phone');
                $table->string('customer_email')->nullable();
                $table->string('shipping_address');
                $table->string('payment_method', 30)->default('momo');
                $table->decimal('subtotal', 15, 2);
                $table->decimal('discount_amount', 15, 2)->default(0);
                $table->decimal('total_amount', 15, 2);
                $table->text('note')->nullable();
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('order_id');
                $table->unsignedBigInteger('product_id');
                $table->string('product_name');
                $table->integer('quantity');
                $table->decimal('price', 15, 2);
                $table->decimal('subtotal', 15, 2);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_status_histories')) {
            Schema::create('order_status_histories', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('order_id');
                $table->string('status');
                $table->string('note')->nullable();
                $table->unsignedBigInteger('changed_by')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        $migration = require database_path('migrations/2026_12_19_000001_create_payments_table.php');
        $migration->up();
    }
}
