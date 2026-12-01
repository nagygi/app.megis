<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A team's diagnosis can have several leaders (17 · 17.2): the leaders are
     * the participant rows with the leader role, so the single column goes.
     * Every main diagnosis already has its leader's row; one missing is added
     * from the column first.
     */
    public function up(): void
    {
        $missing = DB::table('main_diagnoses')
            ->whereNotExists(fn ($query) => $query->select(DB::raw(1))
                ->from('main_diagnosis_participants')
                ->whereColumn('main_diagnosis_participants.main_diagnosis_id', 'main_diagnoses.id')
                ->whereColumn('main_diagnosis_participants.user_id', 'main_diagnoses.leader_id')
                ->where('main_diagnosis_participants.role', 'leader'))
            ->get(['id', 'leader_id', 'created_at']);

        foreach ($missing as $main) {
            DB::table('main_diagnosis_participants')->insert([
                'main_diagnosis_id' => $main->id,
                'user_id' => $main->leader_id,
                'role' => 'leader',
                'created_at' => $main->created_at,
                'updated_at' => now(),
            ]);
        }

        Schema::table('main_diagnoses', function (Blueprint $table) {
            $table->dropForeign(['leader_id']);
            $table->dropIndex(['leader_id', 'stage']);
            $table->dropColumn('leader_id');
        });
    }

    /**
     * Back to one leader: the first current leader of each diagnosis.
     */
    public function down(): void
    {
        Schema::table('main_diagnoses', function (Blueprint $table) {
            $table->foreignId('leader_id')->nullable()->after('product_name')->constrained('users')->restrictOnDelete();
            $table->index(['leader_id', 'stage']);
        });

        $leaders = DB::table('main_diagnosis_participants')
            ->where('role', 'leader')
            ->whereNull('replaced_at')
            ->whereNull('excluded_at')
            ->orderBy('id')
            ->get(['main_diagnosis_id', 'user_id'])
            ->unique('main_diagnosis_id');

        foreach ($leaders as $leader) {
            DB::table('main_diagnoses')->where('id', $leader->main_diagnosis_id)->update(['leader_id' => $leader->user_id]);
        }
    }
};
