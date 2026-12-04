<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->string('department');
            $table->string('photo_url', 1000)->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('medical_team_members')->insert([
            [
                'name' => 'Dr. Chinedu Okafor',
                'title' => 'Chief Surgical Officer',
                'department' => 'General & Minimal Access Surgery Unit',
                'photo_url' => 'https://images.unsplash.com/photo-1769072610024-5b8a50f05c73?auto=format&fit=crop&w=800&q=80',
                'display_order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Dr. Amina Bello',
                'title' => 'Senior Consultant',
                'department' => 'Internal Medicine & Outpatient Services',
                'photo_url' => 'https://images.unsplash.com/photo-1643297654416-05795d62e39c?auto=format&fit=crop&w=800&q=80',
                'display_order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Dr. Tunde Adeyemi',
                'title' => 'Specialist Physician',
                'department' => 'ENT, Diagnostics & Clinical Assessment',
                'photo_url' => 'https://images.unsplash.com/photo-1672655412906-8e10ba6ee373?auto=format&fit=crop&w=800&q=80',
                'display_order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Matron Ngozi Eze',
                'title' => 'Chief Nursing Officer',
                'department' => 'Emergency Triage & Inpatient Ward Care',
                'photo_url' => 'https://images.unsplash.com/photo-1691139601099-932c01ec198b?auto=format&fit=crop&w=800&q=80',
                'display_order' => 4,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_team_members');
    }
};
