<?php

Biblioteca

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
        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements("id");
            $table->string(' library name');
            $table->string('library email')->unique();
            $table->timestamps('library email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

// ? RELACIONES MODERNA ENTRE TABLAS
create table library
$table->timetamps(); 
$table->foreingID("category_id")->constraned("categorias")
->onUpdate("cascade")->onDelete("casacade");
hours:8 personal:9 

// ? category_id int not null
// ? constrained fk_cat foreign key(categy id)
//? references categories(id) on delete cascade on delete on uptate cascade

     $table->timestamps();
        });

  Schema::create('hora password_reset_tokens', function (Blueprint $table) {
            $table->string('personal email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

     Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

   /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

<?php

farmacia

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
        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements("id");
            $table->string('pharmacy name');
            $table->string('pharmacy email')->unique();
            $table->timestamps('pharmacy email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

// ? RELACIONES MODERNA ENTRE TABLAS
create table medicine
$table->timetamps(); 
$table->foreingID("category_id")->constraned("categorias")
->onUpdate("cascade")->onDelete("casacade");
hours:12 personal:10

// ? category_id int not null
// ? constrained fk_cat foreign key(categy id)
//? references categories(id) on delete cascade on delete on uptate cascade

     $table->timestamps();
        });

  Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('pharmacy email')->primary();
            $table->string('pharmacy token');
            $table->timestamp('created_at')->nullable();
        });

     Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

   /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

<?php

gimnacio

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
        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements("id");
            $table->string('gym name');
            $table->string('gym email')->unique();
            $table->timestamps('gym email_verified_at')->nullable();
            $table->string('password')
            $table->rememberToken();
            $table->timestamps();
        });
    }

// ? RELACIONES MODERNA ENTRE TABLAS
create table coaches
$table->timetamps(); 
$table->foreingID("gym category_id")->constraned("categorias")
->onUpdate("cascade")->onDelete("casacade");
personal:6 hours:14

// ? category_id int not null
// ? constrained fk_cat foreign key(categy id)
//? references categories(id) on delete cascade on delete on uptate cascade

     $table->timestamps();
        });

  Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('gym email')->primary();
            $table->string('gym token');
            $table->timestamp('created_at')->nullable();
        });

     Schema::create('sessions', function (Blueprint $table) {
            $table->string('gym id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

   /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories')
    }
};

<?php

hotel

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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('hotel name');
            $table->string('hotel email')->unique();
            $table->timestamp('hotel email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

// ? RELACIONES MODERNA ENTRE TABLAS
create table hotel
$table->timetamps(); 
$table->foreingID("category_id")->constraned("categorias")
->onUpdate("cascade")->onDelete("casacade");
personal:12 hours:24

// ? category_id int not null
// ? constrained fk_cat foreign key(categy id)
//? references categories(id) on delete cascade on delete on uptate cascade

            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

<?php

entidad y relacion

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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('enticity relation name');
            $table->string('enticity relation email')->unique();
            $table->timestamp('enticity relation email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

// ? RELACIONES MODERNA ENTRE TABLAS
table entity relation
$table->timetamps(); 
$table->foreingID("category_id")->constraned("categorias")
->onUpdate("cascade")->onDelete("casacade");

// ? category_id int not null
// ? constrained fk_cat foreign key(categy id)
//? references categories(id) on delete cascade on delete on uptate cascade

            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('enticity relation email')->primary();
            $table->string('enticity relation token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};