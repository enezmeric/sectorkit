<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', fn (Blueprint $table) => $table->json('price')->nullable());

        // One row for every five minutes an appointment takes. The unique key makes the database refuse an overlap.
        Schema::create('appointment_holds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->string('slot_key')->unique();
        });

        // Until now an appointment only blocked its start time.
        DB::table('appointments')->whereNotNull('slot_key')->orderBy('id')->each(function (object $appointment) {
            $time = strtotime($appointment->starts_at);

            do {
                DB::table('appointment_holds')->insertOrIgnore([
                    'appointment_id' => $appointment->id,
                    'slot_key' => $appointment->team_member_id.'|'.date('Y-m-d H:i', intdiv($time, 300) * 300),
                ]);
                $time += 300;
            } while ($time < strtotime($appointment->ends_at));
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropUnique(['slot_key']);
            $table->dropColumn('slot_key');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', fn (Blueprint $table) => $table->string('slot_key')->nullable()->unique());

        DB::table('appointments')->where('status', '!=', 'cancelled')->orderBy('id')->each(
            fn (object $appointment) => DB::table('appointments')->where('id', $appointment->id)->update([
                'slot_key' => $appointment->team_member_id.'|'.date('Y-m-d H:i', strtotime($appointment->starts_at)),
            ])
        );

        Schema::dropIfExists('appointment_holds');
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn('price'));
    }
};
