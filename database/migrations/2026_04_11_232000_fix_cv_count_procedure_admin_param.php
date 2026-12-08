<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS get_cv_count_per_user');

        DB::unprepared("
            CREATE PROCEDURE get_cv_count_per_user(IN p_user_id INT)
            BEGIN
                SELECT
                    u.id,
                    u.nom,
                    u.prenom,
                    u.email,
                    COUNT(c.id) AS total_cvs
                FROM users u
                LEFT JOIN cvs c ON c.user_id = u.id
                WHERE (p_user_id = 0 OR u.id = p_user_id)
                GROUP BY u.id, u.nom, u.prenom, u.email
                ORDER BY total_cvs DESC, u.id DESC;
            END
        ");
    }

    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS get_cv_count_per_user');

        DB::unprepared("
            CREATE PROCEDURE get_cv_count_per_user(IN p_user_id INT)
            BEGIN
                SELECT
                    u.id,
                    u.nom,
                    u.prenom,
                    u.email,
                    COUNT(c.id) AS total_cvs
                FROM users u
                LEFT JOIN cvs c ON c.user_id = u.id
                WHERE (p_user_id IS NULL OR u.id = p_user_id)
                GROUP BY u.id, u.nom, u.prenom, u.email
                ORDER BY total_cvs DESC, u.id DESC;
            END
        ");
    }
};

