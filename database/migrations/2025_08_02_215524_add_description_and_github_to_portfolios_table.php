<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega los campos description y github_repo a la tabla portfolios.
     *
     * Este método agrega dos nuevos campos a la tabla portfolios:
     * - description: campo de texto para descripción detallada del proyecto
     * - github_repo: campo de texto para URL del repositorio de GitHub
     *
     * @author Fabian Silva <fabian.silva@consulti.ec>
     * @version 1.0
     *
     * @return void
     */
    public function up()
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->text('description')->nullable()->after('title');
            $table->string('github_repo')->nullable()->after('link');
        });
    }

    /**
     * Revierte los cambios realizados en el método up().
     *
     * Este método elimina los campos description y github_repo de la tabla portfolios,
     * restaurando la estructura original de la tabla.
     *
     * @author Fabian Silva <fabian.silva@consulti.ec>
     * @version 1.0
     *
     * @return void
     */
    public function down()
    {
        Schema::table('portfolios', function (Blueprint $table) {
            $table->dropColumn(['description', 'github_repo']);
        });
    }
};
