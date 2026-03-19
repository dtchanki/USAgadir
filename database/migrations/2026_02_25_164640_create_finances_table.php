<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Cette méthode crée la table 'finances' dans ta base de données.
     */
    public function up(): void {
        Schema::create('finances', function (Blueprint $table) {
            // Identifiant unique de la transaction
            $table->id();

            // Libellé de l'opération (ex: "Achat de chaises" ou "Offrande culte dimanche")
            $table->string('description');

            // Montant précis (15 chiffres au total, 2 après la virgule)
            // On utilise decimal pour éviter les erreurs d'arrondi sur l'argent
            $table->decimal('amount', 15, 2);

            // Type de flux : Entrée (income) ou Sortie (expense)
            $table->enum('type', ['income', 'expense']);

            // Catégorie pour les rapports (ex: Dîme, Offrande, Loyer, Social)
            $table->string('category');

            // Lien vers le membre : Facultatif (nullable).
            // Si on supprime le membre, l'argent reste en base mais le nom devient vide (nullOnDelete)
            $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete();

            // Lien vers l'événement : permet de savoir quelle offrande vient de quel culte/event
            $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();

            // Lien vers l'administrateur qui a fait la saisie (Traçabilité)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Date réelle où l'argent a été encaissé ou dépensé
            $table->date('transaction_date');

            // Dates automatiques de création et de modification de la ligne
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * Cette méthode permet d'annuler la création de la table si besoin.
     */
    public function down(): void
    {
        Schema::dropIfExists('finances');
    }
};
