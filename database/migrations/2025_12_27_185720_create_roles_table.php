<?php

use App\Core\Database\Migration;
use App\Core\Database\Schema;
use App\Core\Database\Blueprint;

class CreateRolesTable extends Migration {
    public function up() {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // Seed default roles
        $db = (new \App\Core\Model())->getDb();
        $db->exec("INSERT INTO roles (name) VALUES ('Admin'), ('User')");
    }

    public function down() {
        Schema::dropIfExists('roles');
    }
}
