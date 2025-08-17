<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGradesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId("student_id")->constrained("users")->onDelete("cascade");
            $table->foreignId("subject_id")->constrained()->onDelete("cascade");
            $table->foreignId("teacher_id")->constrained("users")->onDelete("cascade");
            $table->decimal("grade", 5, 2); // Note sur 20
            $table->string("type"); // exam, homework, quiz
            $table->text("comment")->nullable();
            $table->date("date");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('grades');
    }
}
