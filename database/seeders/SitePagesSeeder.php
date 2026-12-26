<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SitePagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'accueil', 'title' => 'Accueil', 'meta_title' => 'Tremplin Banque | L’élan de vos projets',
                'meta_description' => 'Découvrez les comptes et services fictifs de Tremplin Banque et suivez votre demande en ligne.',
                'hero' => ['eyebrow' => 'VOTRE BANQUE, À VOTRE RYTHME', 'heading' => 'Donnez de l’élan à vos projets.', 'body' => 'Une banque simple, proche et moderne. Créez votre espace en quelques minutes et suivez votre demande en ligne.', 'image' => 'images/hero-home.png'],
                'sections' => [],
            ],
            [
                'slug' => 'a-propos', 'title' => 'À propos', 'meta_title' => 'À propos | Tremplin Banque',
                'meta_description' => 'Découvrez la mission, la vision et les valeurs de Tremplin Banque.',
                'hero' => ['eyebrow' => 'À PROPOS DE TREMPLIN', 'heading' => 'Un point d’appui pour chaque projet.', 'body' => 'Étudiant, salarié ou entrepreneur, chacun mérite des services compréhensibles et un accompagnement de proximité.', 'image' => 'images/hero-about-diverse.png'],
                'sections' => [
                    ['key' => 'mission', 'type' => 'story', 'heading' => 'Une idée simple, un objectif clair', 'body' => 'Tremplin Banque est née d’une idée simple : chaque projet mérite un point d’appui. Notre mission est de rendre les services bancaires compréhensibles et accessibles à tous.', 'settings' => ['eyebrow' => 'NOTRE MISSION', 'aside' => 'Faire de chaque démarche un pas plus simple vers l’avenir.']],
                    ['key' => 'values', 'type' => 'cards', 'heading' => 'Les valeurs qui nous guident', 'body' => 'Quatre engagements orientent chaque échange et chaque démarche.', 'settings' => ['cards' => [
                        ['icon' => 'users', 'title' => 'Proximité', 'body' => 'Vous écouter et vous accompagner avec attention.'],
                        ['icon' => 'eye', 'title' => 'Transparence', 'body' => 'Expliquer les conditions avec des mots simples.'],
                        ['icon' => 'shield', 'title' => 'Sécurité', 'body' => 'Protéger les informations et les accès.'],
                        ['icon' => 'sparkles', 'title' => 'Innovation', 'body' => 'Simplifier les démarches grâce au numérique.'],
                    ]]],
                ],
            ],
            [
                'slug' => 'services', 'title' => 'Services', 'meta_title' => 'Services bancaires | Tremplin Banque',
                'meta_description' => 'Découvrez les services fictifs de démonstration de Tremplin Banque.',
                'hero' => ['eyebrow' => 'DES SERVICES POUR VOS PROJETS', 'heading' => 'Le quotidien, en plus simple.', 'body' => 'Découvrez les services de démonstration conçus pour accompagner vos dépenses, vos projets et votre activité.', 'image' => 'images/hero-services.png'],
                'sections' => [
                    ['key' => 'service-list', 'type' => 'service_catalog', 'heading' => 'Des services pensés pour chaque étape', 'body' => 'Du quotidien aux projets à venir, explorez les principales fonctionnalités présentées par Tremplin Banque. Chaque fiche précise ce que le service peut apporter et comment il s’intègre dans votre parcours.', 'settings' => ['cards' => [
                        ['icon' => 'card', 'label' => 'AU QUOTIDIEN', 'title' => 'Carte bancaire', 'body' => 'Une carte de paiement pour régler vos achats et retirer des espèces, avec des repères clairs sur son utilisation.', 'points' => ['Paiements chez les commerçants et en ligne', 'Retraits aux distributeurs', 'Conseils en cas de perte ou de vol'], 'action' => 'Voir les comptes'],
                        ['icon' => 'transfer', 'label' => 'TRANSFERTS', 'title' => 'Virements', 'body' => 'Découvrez le parcours de transfert d’argent, de l’ajout d’un bénéficiaire au suivi de l’opération.', 'points' => ['Virement ponctuel ou programmé', 'Informations de bénéficiaire regroupées', 'Suivi du statut depuis votre espace'], 'action' => 'Découvrir le parcours'],
                        ['icon' => 'chart', 'label' => 'PRÉPARER L’AVENIR', 'title' => 'Épargne', 'body' => 'Organisez vos objectifs et visualisez une progression régulière pour donner une direction à vos économies.', 'points' => ['Objectifs liés à vos projets', 'Rythme d’épargne à définir', 'Vue synthétique de votre progression'], 'action' => 'Comparer les comptes'],
                        ['icon' => 'briefcase', 'label' => 'PROJETS', 'title' => 'Financement', 'body' => 'Explorez les informations à réunir avant d’étudier une solution de financement adaptée à un projet.', 'points' => ['Présentation des étapes d’une demande', 'Liste des pièces à préparer', 'Suivi des échanges et de l’avancement'], 'action' => 'Voir les étapes'],
                        ['icon' => 'devices', 'label' => 'EN LIGNE', 'title' => 'Espace client', 'body' => 'Un point d’accès central pour retrouver les demandes, les documents transmis et les messages liés à votre parcours.', 'points' => ['Demandes rassemblées au même endroit', 'État d’avancement consultable', 'Échanges avec l’équipe depuis votre espace'], 'action' => 'Créer mon espace'],
                    ]]],
                ],
            ],
            [
                'slug' => 'comptes', 'title' => 'Nos comptes', 'meta_title' => 'Nos comptes | Tremplin Banque',
                'meta_description' => 'Comparez les offres fictives courant, épargne et professionnel.',
                'hero' => ['eyebrow' => 'TROUVEZ VOTRE FORMULE', 'heading' => 'Un compte adapté à votre prochain pas.', 'body' => 'Comparez trois offres de démonstration et découvrez l’utilité de chaque formule selon vos besoins.', 'image' => 'images/hero-accounts-diverse.png'],
                'sections' => [],
            ],
            [
                'slug' => 'ouvrir-un-compte', 'title' => 'Ouvrir un compte', 'meta_title' => 'Ouvrir un compte en ligne | Tremplin Banque',
                'meta_description' => 'Découvrez les étapes du parcours fictif de demande de compte.',
                'hero' => ['eyebrow' => 'UN PARCOURS GUIDÉ', 'heading' => 'Votre prochain pas, en toute clarté.', 'body' => 'Préparez les informations et pièces justificatives demandées, puis suivez chaque étape depuis votre espace client.', 'image' => 'images/hero-account.png'],
                'sections' => [
                    ['key' => 'steps', 'type' => 'steps', 'heading' => 'Quatre étapes pour avancer', 'body' => 'La demande reste consultable à chaque étape du parcours.', 'settings' => ['items' => [
                        ['icon' => 'user', 'title' => 'Créez votre espace', 'body' => 'Renseignez votre identité et vérifiez votre adresse e-mail avec un code temporaire.'],
                        ['icon' => 'shield', 'title' => 'Attendez la validation', 'body' => 'Un administrateur vérifie votre inscription. Le tableau de bord reste en attente jusque-là.'],
                        ['icon' => 'file', 'title' => 'Choisissez un compte', 'body' => 'Après validation, sélectionnez une offre et joignez toutes les pièces justificatives demandées.'],
                        ['icon' => 'mail', 'title' => 'Suivez les instructions', 'body' => 'Consultez l’état de votre demande et les messages reçus dans votre espace.'],
                    ]]],
                    ['key' => 'documents', 'type' => 'notice', 'heading' => 'Préparez vos pièces justificatives', 'body' => 'Joignez chaque document demandé au format JPG, PNG ou PDF, dans la limite de 2 Mo par fichier. Le dossier pourra être examiné lorsque toutes les pièces requises auront été transmises.'],
                ],
            ],
            [
                'slug' => 'faq', 'title' => 'Questions fréquentes', 'meta_title' => 'Questions fréquentes | Tremplin Banque',
                'meta_description' => 'Trouvez les réponses aux questions sur le parcours de démonstration.',
                'hero' => ['eyebrow' => 'BESOIN D’UNE RÉPONSE ?', 'heading' => 'Les réponses, sans détour.', 'body' => 'Retrouvez les informations utiles sur l’inscription, les demandes et la sécurité de votre espace fictif.', 'image' => 'images/hero-contact.png'],
                'sections' => [
                    ['key' => 'questions', 'type' => 'faq', 'heading' => 'Questions fréquentes', 'body' => '', 'settings' => ['items' => [
                        ['question' => 'Puis-je ouvrir un compte en ligne ?', 'answer' => 'Oui. La demande se fait depuis votre espace client après validation de l’inscription.'],
                        ['question' => 'Je n’ai pas reçu mon code e-mail.', 'answer' => 'Vérifiez les courriers indésirables, puis demandez un nouveau code après le délai affiché.'],
                        ['question' => 'Pourquoi mon tableau de bord est-il en attente ?', 'answer' => 'Un administrateur doit confirmer votre inscription avant que vous puissiez déposer une demande de compte.'],
                        ['question' => 'Puis-je demander plusieurs comptes ?', 'answer' => 'Oui. Chaque compte fait l’objet d’une demande distincte dans ce projet pédagogique.'],
                        ['question' => 'La banque vous demandera-t-elle mon mot de passe ?', 'answer' => 'Jamais. Ne communiquez votre mot de passe à personne.'],
                        ['question' => 'Dois-je téléverser de vrais justificatifs ?', 'answer' => 'Non. Utilisez uniquement des documents fictifs, sans données personnelles réelles.'],
                    ]]],
                ],
            ],
            [
                'slug' => 'contact', 'title' => 'Contact', 'meta_title' => 'Contact | Tremplin Banque',
                'meta_description' => 'Contactez l’équipe pédagogique de Tremplin Banque.',
                'hero' => ['eyebrow' => 'NOUS SOMMES À VOTRE ÉCOUTE', 'heading' => 'Parlons de votre projet.', 'body' => 'Envoyez un message à l’équipe Tremplin Banque. Nous vous répondrons dans le cadre du projet pédagogique.', 'image' => 'images/hero-contact.png'],
                'sections' => [],
            ],
            [
                'slug' => 'mentions-legales', 'title' => 'Mentions légales et confidentialité', 'meta_title' => 'Mentions légales | Tremplin Banque',
                'meta_description' => 'Informations légales et règles de confidentialité de ce projet fictif.',
                'hero' => ['eyebrow' => 'INFORMATIONS DU PROJET', 'heading' => 'Clarté et respect des données.', 'body' => 'Les informations ci-dessous décrivent le cadre pédagogique et les limites de Tremplin Banque.', 'image' => 'images/hero-account.png'],
                'sections' => [
                    ['key' => 'legal', 'type' => 'legal', 'heading' => 'Banque fictive et données de démonstration', 'body' => 'Tremplin Banque est une banque fictive créée dans un but exclusivement pédagogique. Elle ne fournit aucun service financier réel. N’entrez aucune information bancaire réelle et ne téléversez aucune pièce d’identité réelle. Les données de démonstration sont supprimées à la fin du projet. Le site est édité par une équipe étudiante sous la supervision de son encadreur.', 'settings' => ['items' => ['Aucun paiement, dépôt, crédit ou virement réel.', 'Aucune connexion à un système bancaire.', 'Les données et fichiers utilisés doivent être fictifs.', 'Les essais de sécurité sont limités à l’environnement autorisé du projet.']]],
                ],
            ],
        ];

        foreach ($pages as $pageData) {
            $hero = $pageData['hero'];
            $sections = $pageData['sections'];
            unset($pageData['hero'], $pageData['sections']);

            DB::table('site_pages')->updateOrInsert(
                ['slug' => $pageData['slug']],
                [...$pageData, 'is_published' => true, 'updated_at' => now(), 'created_at' => now()]
            );

            $pageId = DB::table('site_pages')->where('slug', $pageData['slug'])->value('id');
            $allSections = [
                ['key' => 'hero', 'type' => 'hero', 'heading' => $hero['heading'], 'body' => $hero['body'], 'media_path' => $hero['image'] ?? null, 'settings' => ['eyebrow' => $hero['eyebrow']]],
                ...array_map(fn (array $section): array => [
                    'key' => $section['key'],
                    'type' => $section['type'],
                    'heading' => $section['heading'],
                    'body' => $section['body'],
                    'media_path' => $section['media_path'] ?? null,
                    'settings' => $section['settings'] ?? [],
                ], $sections),
            ];

            foreach ($allSections as $index => $section) {
                DB::table('page_sections')->updateOrInsert(
                    ['site_page_id' => $pageId, 'section_key' => $section['key']],
                    [
                        'section_type' => $section['type'],
                        'heading' => $section['heading'],
                        'body' => $section['body'],
                        'media_path' => $section['media_path'],
                        'settings' => json_encode($section['settings'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'sort_order' => $index,
                        'is_visible' => true,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
