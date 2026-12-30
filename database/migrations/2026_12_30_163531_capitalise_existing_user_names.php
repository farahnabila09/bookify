<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * New names are saved in capital letters with single spaces (see User::name()).
     * This brings the names of people who registered before that rule into line.
     * Booking records keep the name they were made with.
     */
    public function up(): void
    {
        DB::table('users')->select(['id', 'name'])->orderBy('id')->each(function (object $user): void {
            $name = mb_strtoupper(preg_replace('/\s+/u', ' ', trim($user->name)));

            if ($name !== $user->name) {
                DB::table('users')->where('id', $user->id)->update(['name' => $name]);
            }
        });
    }

    /**
     * The original mix of capital and small letters is not kept, so there is nothing to undo.
     */
    public function down(): void
    {
        //
    }
};
