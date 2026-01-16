<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyStatusColumnInCertificationApplicationsTable extends Migration
{
    public function up()
    {
        Schema::table('certification_applications', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'ongoing', 'completed', 'cancelled', 'rejected'])
                  ->default('pending')
                  ->notNull()
                  ->change();
        });
    }

    public function down()
    {
        Schema::table('certification_applications', function (Blueprint $table) {
            // Rollback to previous column type, assuming it was string or something similar
            $table->string('status')->default('pending')->change();
        });
    }
}
