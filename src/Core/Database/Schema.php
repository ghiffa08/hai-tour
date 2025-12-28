<?php

namespace App\Core\Database;

use App\Core\Model;

class Schema {
    public static function create($table, $callback) {
        // A very simple schema builder
        // $callback($blueprint) - we'll skip blueprint builder for now and just pass SQL snippets or similar
        // Or to keep it simple and working: we can just execute raw SQL in callback if we want flexibility.
        
        // But to look like Laravel: Schema::create('users', function($table) { ... });
        // Let's make a mini Blueprint.
        
        $blueprint = new Blueprint($table);
        $callback($blueprint);
        
        $sql = $blueprint->toSql();
        
        // Execute SQL via Model instance (need static access or new instance)
        $db = (new Model())->getDb(); // We need a public getter for DB or static instance
        $db->exec($sql);
    }
    
    public static function dropIfExists($table) {
        $db = (new Model())->getDb();
        $db->exec("DROP TABLE IF EXISTS $table");
    }
}
