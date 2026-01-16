<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('certification_applications', function (Blueprint $table) {
            $table->string('payment_method')->after('emergency_contact_relationship');
            $table->string('screenshot_payment')->nullable()->after('payment_method');
        });
    }

    public function down()
    {
        Schema::table('certification_applications', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'screenshot_payment']);
        });
    }
};