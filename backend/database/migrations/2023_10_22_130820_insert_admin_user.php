<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        \Illuminate\Support\Facades\DB::insert(
            'insert into users (name, email, password, role) values (?, ?, ?, ?)',
            ['churakovmike', 'churakovmike@mail.ru', '$2y$10$Xb4E0i4mpenFFPLTij8BCu6NgzLnIGjK/3AlNAH5nclg3fE.aHvta', 'admin']);

        \Illuminate\Support\Facades\DB::insert(
            'insert into users (name, email, password, role) values (?, ?, ?, ?)',
            ['IvanValyn', 'vie95@mail.ru', '$2y$10$GMdHnM6uILGfq0vD9PnCvOqqidd1iVuZeDehbz396dHFf5FJ9vX.6', 'admin']);
    }

    public function down(): void
    {
        \Illuminate\Support\Facades\DB::delete('delete from users where email = ?', ['churakovmike@mail.ru']);
    }
};
