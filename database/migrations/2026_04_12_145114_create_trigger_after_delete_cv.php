<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Nettoyer anciens triggers si deja existants
        //هنا كنمسحو trigger قديم إلا كان موجود.
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_delete_cvs');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_delete_cvs');

        // Trigger BEFORE DELETE avec OLD pour garder les infos avant suppression
        //كتستعمل باش نشغلو SQL raw مباشرة.
// حيت CREATE TRIGGER ماكتخدمش بquery builder ديال Laravel.
        DB::unprepared("
            CREATE TRIGGER trg_before_delete_cvs
            BEFORE DELETE ON cvs
            FOR EACH ROW
            BEGIN
                INSERT INTO logs (
                    cv_id,
                    nom,
                    prenom,
                    email,
                    titre,
                    message,
                    deleted_at,
                    created_at,
                    updated_at
                )
                VALUES (
                    OLD.id,
                    OLD.nom,
                    OLD.prenom,
                    OLD.email,
                    OLD.titre,
                    'Ce CV est supprime',
                    NOW(),
                    NOW(),
                    NOW()
                );
            END
        ");
    }
//Now() التاريخ والوقت الحالي.
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_delete_cvs');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_delete_cvs');
    }
};
