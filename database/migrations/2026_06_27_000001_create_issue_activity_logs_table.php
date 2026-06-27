<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('issue_activity_logs', function (Blueprint $table) {
            $table->bigIncrements('activity_id');
            $table->unsignedBigInteger('issue_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action_type', 150);
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->timestamp('action_time')->useCurrent();

            $table->foreign('issue_id')->references('issue_id')->on('issues')->onDelete('cascade');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('set null');

            $table->index(['issue_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('issue_activity_logs');
    }
};
