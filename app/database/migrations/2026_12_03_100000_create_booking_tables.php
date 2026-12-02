<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Booking system. All money is stored as whole RWF (unsigned big integers) — RWF has no minor
 * units, and integers avoid floating-point rounding bugs. USD is only ever a display reference.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $t) {
            $t->unsignedBigInteger('price_from')->nullable()->change();
        });

        Schema::create('locations', function (Blueprint $t) {
            $t->id();
            $t->string('type')->default('shop')->index(); // shop | site
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('address')->nullable();
            $t->string('city')->nullable();
            $t->decimal('lat', 10, 7);
            $t->decimal('lng', 10, 7);
            $t->string('phone')->nullable();
            $t->string('hours')->nullable();
            $t->text('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('packages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('tagline')->nullable();
            $t->text('description')->nullable();
            $t->unsignedBigInteger('price');
            $t->unsignedSmallInteger('people_included')->default(1);
            $t->unsignedBigInteger('extra_person_price')->nullable();
            $t->unsignedSmallInteger('duration_minutes')->nullable();
            $t->json('includes')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        // Custom pricing: person price = level.price × role.multiplier + role.surcharge
        Schema::create('service_levels', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->text('description')->nullable();
            $t->unsignedBigInteger('price');
            $t->unsignedSmallInteger('duration_minutes')->nullable();
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('person_roles', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('multiplier', 5, 2)->default(1);
            $t->unsignedBigInteger('surcharge')->default(0);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('reference', 16)->unique();
            $t->string('kind')->default('booking');      // booking | request (quote needing manager approval)
            $t->string('status')->default('pending')->index(); // pending | confirmed | completed | cancelled
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // customer account (mobile app, later)

            $t->string('customer_name');
            $t->string('customer_email');
            $t->string('customer_phone', 40);

            $t->string('mode');                          // studio (client comes to us) | home (we go to client)
            $t->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $t->string('address')->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->boolean('in_kigali')->nullable();
            $t->decimal('distance_km', 7, 1)->nullable();

            $t->string('pricing_type');                  // package | custom
            $t->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedSmallInteger('people_count')->default(1);
            $t->json('items')->nullable();               // price breakdown snapshot (prices can change later; bookings must not)
            $t->unsignedBigInteger('subtotal')->default(0);
            $t->unsignedBigInteger('discount')->default(0);
            $t->unsignedBigInteger('travel_fee')->default(0);
            $t->unsignedBigInteger('total')->default(0);
            $t->decimal('usd_rate', 10, 2)->nullable();  // RWF per USD at the time of booking (reference only)

            $t->date('event_date');
            $t->time('event_time')->nullable();
            $t->text('notes')->nullable();

            $t->string('payment_status')->default('unpaid')->index(); // unpaid | partial | paid
            $t->unsignedBigInteger('paid_amount')->default(0);
            $t->string('ip', 45)->nullable();
            $t->timestamps();
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('amount');
            $t->string('method')->default('cash');      // cash | momo | card | bank | other
            $t->string('status')->default('completed'); // online providers will use pending/failed later
            $t->string('reference')->nullable();
            $t->string('provider')->nullable();         // reserved for payment-API integration
            $t->string('provider_ref')->nullable();
            $t->text('notes')->nullable();
            $t->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });

        Schema::create('booking_staff', function (Blueprint $t) {
            $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->primary(['booking_id', 'user_id']);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['booking_staff', 'payments', 'bookings', 'person_roles', 'service_levels', 'packages', 'locations'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
