<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompetitionsTable extends Migration
{
    public function up()
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('category');
            $table->string('level');
            $table->dateTime('deadline');
            $table->string('type');
            $table->string('status');
            $table->string('organizer');
            $table->string('prize')->nullable(); // <-- 补上这一行！
            $table->string('attachment')->nullable();
            $table->boolean('recommended')->default(false);
            $table->string('image')->nullable();
            $table->text('details');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('competitions');
    }
}
