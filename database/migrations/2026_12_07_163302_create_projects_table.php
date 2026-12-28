<?php

use App\Enum\ProjectStatus as EnumProjectStatus;
use App\Http\Controllers\Enum\ProjectStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('project_name');
            $table->date('start_time');
            $table->date('end_time')->nullable();
            $table->string('project_url');
            $table->string('github_url');
            $table->string('role');
            $table->enum('status',EnumProjectStatus::cases());
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
