<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['slug' => 'courant', 'name' => 'Compte Courant', 'short_description' => 'Pour gérer les opérations habituelles au même endroit.', 'description' => 'Le compte courant sert à recevoir des revenus et à régler les dépenses de tous les jours. Il convient aux paiements, retraits et virements que vous effectuez régulièrement.', 'initial_deposit' => 25, 'monthly_fee' => 1, 'annual_interest_rate' => null, 'sort_order' => 1, 'documents' => ['id_front' => 'Carte d’identité (recto)', 'id_back' => 'Carte d’identité (verso)', 'identity_photo' => 'Photo d’identité']],
            ['slug' => 'epargne', 'name' => 'Compte Épargne', 'short_description' => 'Pour mettre de côté en vue d’un objectif.', 'description' => 'Le compte épargne aide à séparer une réserve d’argent des dépenses courantes. Il peut servir à préparer un achat, des études ou une période imprévue, en suivant une progression dans le temps.', 'initial_deposit' => 10, 'monthly_fee' => 0, 'annual_interest_rate' => 3.500, 'sort_order' => 2, 'documents' => ['id_front' => 'Carte d’identité (recto)', 'id_back' => 'Carte d’identité (verso)', 'identity_photo' => 'Photo d’identité']],
            ['slug' => 'professionnel', 'name' => 'Compte Professionnel', 'short_description' => 'Pour distinguer les opérations d’une activité professionnelle.', 'description' => 'Le compte professionnel permet de regrouper les revenus et dépenses liés à une activité. Il aide les commerçants, indépendants et petites entreprises à suivre leurs encaissements, achats et paiements de fournisseurs séparément du budget personnel.', 'initial_deposit' => 100, 'monthly_fee' => 5, 'annual_interest_rate' => null, 'sort_order' => 3, 'documents' => ['id_front' => 'Carte d’identité (recto)', 'id_back' => 'Carte d’identité (verso)', 'identity_photo' => 'Photo d’identité', 'business_proof' => 'Justificatif d’activité']],
        ];

        foreach ($types as $type) {
            $documents = $type['documents'];
            unset($type['documents']);

            DB::table('account_types')->updateOrInsert(
                ['slug' => $type['slug']],
                [...$type, 'is_active' => true, 'updated_at' => now(), 'created_at' => now()]
            );

            $accountTypeId = DB::table('account_types')->where('slug', $type['slug'])->value('id');

            $sortOrder = 0;
            foreach ($documents as $documentType => $label) {
                $sortOrder++;
                DB::table('account_type_requirements')->updateOrInsert(
                    ['account_type_id' => $accountTypeId, 'document_type' => $documentType],
                    ['label' => $label, 'is_required' => true, 'sort_order' => $sortOrder, 'created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }
}
