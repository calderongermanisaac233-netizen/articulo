<?php

hotel

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};

<?php

carrer

use illuminate\Database\Migrations\Migration;
use Illuminate\Database\Migrations\Blueprint;
use Illuminate\Databaste\Migrations\Schema;

return new class extends Migration
{
    'faker_locales' => env ('APP_FAKER_LOCALE' ,en_us)
    \**
    * Run the migrations.
*\
public functions up (): variant_void
[
    Schema::create('jobs' , functions  (Blueprint $table) 
        $table->id();
        $table->string('queue')->index();
        $table->longtext('payload');
        $table->unsignedTinyInteger('attempts');
        $table->unsignedInteger('reserved_at')->nullable();
        $table->unsingnedInteger('available_at');
        $table->unsignedInteger('created_at');
});

    Schema:: create('job_batcher', function (Blueprint $table) [
        $table->string('id')->primary();
        $table->string('name');
        $table->integer('total_jobs');
        $table->integer('pending_jobs');
        $table->integer('failed_jobs');
        $table->longText('failed_job_ids');
        $table->integer('cancelled_at')nullable->();
        $table->mediumtext('optiops')nullable->();
        $table->integer('created_at');
        $table->integer('finished_at')->nullable->();
});

    Schema:: create('failed_jobs', function (Blueprint $tabla) [
        $table->id();
        $table->string('uuid')->unique();
        $table->text('connection');
        $table->text('queue');
        $table->longtext('payload');
        $table->longtext('exception');
        $table->timestamp('failed_at')->useCurrent();
        });
    ]

    /**
     * Resevelse the Migrations
     * /
    public functions down(): void
    {
        Schema::dropIfExist('jobs');
        Schema::dropIfExist('job_batches');
        Schema::dropIfExist('failed_jobs');
};

<?php

Farmacia

use illuminate\Database\Migrations\Migration
use illuminate\Database\Migrations\Migration
use illuminate\Database\Migrations\Migration

return new class extends Migration
{
    'faker_locales' => env ('APP_FAKER_LOCALES',en us)
    \**
    *Run the migrations.
*\
public funtions up (): variant_void
[
    Schema::create('jobs' , functions (Blueprint $table) {
        $table->id();
        $table->string('queue')->index();
        $table->longtext('payloand');
        $table->unsignedTinyInteger('attempts');
        $table->unsinedInteger('reseved_at')->nullable();
        $table->unsinedInteger('available');
        $table->unsinedInterger('created_at');
});

    Schema::create('job_batcher' , functions (Blueprint $table) {
        $table->string('id')->primary();
        $table->string('name');
        $table->integer('total_jobs');
        $table->integer('pending_jobs');
        $table->integer('failed_jobs');
        $table->longText('failed_job_ids');
        $table->integer('cancelled_at')nullable->();
        $table->mediumtext('optiops')nullable->();
        $table->integer('created_at');
        $table->integeer('finished_at')->nullable();
})

    Schema::create('failed_jobs', funtion (Blueprint $table) {
        $table->id();
        $table->string('uuid')->unique();
        $table->text('connections');
        $table->longtext('queue');
        $table->longtext('exceptions');
        $table->timestamp('failed_at')->nullable();
        });

    ]
    /** 
     * Resevelse the Migrations
    * /
    public funtions down (): void
    }
    Schema::dropIfExist('jobs');
    Schema::dropIfExist('job_batches');
    Schema::dropIexist('failed_jobs');
};

>?php

Gimnacio

use illuminate\Database\Migrations\Migration
use illuminate\Database\Migrations\Migration
use illuminate\Database\Migrations\Migration

return new class extends Migration
{
    'faker_locales' =>env ('APP_FAKER_LOCALES',en su)
    \**
    *Run the Migration
\*
public functions up (): void
[
    Schema::create('jobs' , functions (Blueprint $table) {
        $table->();
        $table->string('queue')->index();
        $table->longtext('payloand');
        $table->unsignedTinyInterger('attempts');
        $table->unsignedInterger('reseved_at')->nullable();
        $table->unsignedInterger('available_at');
]);

    Schema::create('job_batcher' , functions (blueprint $table) {
        $tables->string('id')->primary();
        $table->string('name');
        $table->string('total_jobs');
        $table->integer('peding_jobs');
        $table->integer('failed_jobs');
        $table->longText('failed_job_ids);
        $table->integer('cancelled_at')->nullable();
        $table->mediumtext('options')->nullable();
        $table->integer('created_at');
        $table->integer('finished_at')->nullable();
})

    Schema::create('failed_jobs' , funtion (blueprint $table) {
        $table->id();
        $table->string('uuid')->unique();
        $table->text('connections');
        $table->longtext('queue');
        $table->longtext('exceptions');
        $table->timetasp('failed_at')->nullable();
        });

]
/**
 * Run the Migration
\*
public funtons up ():
};

>?php

entidada y relacion

use illuminate\Database\Migrations\Migration
use illuminate\Database\Migrations\Migration
use illuminate\Database\Migrations\Migration

retuns new class extends Migration

{
    'faker_locales' =>env ('APP -FAKER_LOCALES'en,us)
    \**
    *Run the migrations
*\
public funtionc up (): void
[
    Schema::create('jobs', functions (Blueprint $table) {
        $table->();
        $table->string('queue')->index();
        $table->longtext('payloand');
        $table->unsignedTinyInterger('attempts');
        $table->unsinedInterger('reserved_at')->nullable();
        $table->unsignedInterger('available_at');
});
    Schema::create('job_batcher' , funtions (Blueprint $table) {
        $table->string('id')->primary();
        $table->string('name');
        $table->string('totaL_jobs');
        $table->Interger('peding_jobs');
        $table->Integer('failed_jobs');
        $table->longtext('failed_job_ids);
        $table->interger('cancelled_at')->nullable();
        $table->mediumtext('options')->nullable();
        $table->interger('creted_at');
        $table->interger('finished_at')->nullable();
})

    Shema::crete('failed jobs' , function (blueprint $table) {
        $table->id();
        $table->string('uuid')->unique();
        $table->text('connctions');
        $table->longtext('queue');
        $table->longtext('exceptions');
        $table->timetasp('failed_at')->nullable();
        });

]
/** 
 * Run the migration
\*
public funtions up ();
};