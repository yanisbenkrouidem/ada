@extends('layouts.app')

@section('title', 'Déclaration d\'Accessibilité - ADA Location')

@section('content')
<!-- Hero Section Minimaliste -->
<div class="bg-gray-50 pt-32 pb-16 lg:pt-40 lg:pb-20 border-b border-gray-100">
    <div class="container mx-auto px-6 max-w-4xl">
        <span class="text-xs font-bold uppercase tracking-[0.3em] text-emerald-600 mb-4 block">
            Engagement & Inclusion
        </span>
        <h1 class="text-4xl lg:text-6xl font-bold text-gray-900 mb-6 tracking-tight">
            Déclaration d'accessibilité
        </h1>
        <p class="text-lg text-gray-600 leading-relaxed">
            Un site web accessible est un site qui permet à tous les internautes d'accéder à ses contenus sans difficulté, y compris aux personnes qui présentent un handicap et utilisent des logiciels ou matériels spécialisés.
        </p>
    </div>
</div>

<!-- Contenu principal -->
<div class="container mx-auto px-6 py-16 max-w-4xl">
    
    <div class="space-y-16">
        
        <!-- Qu'est-ce que l'accessibilité -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Qu'est-ce que l'accessibilité numérique ?</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>Un site accessible permet par exemple de :</p>
                <ul class="list-disc pl-5 space-y-2 mt-4">
                    <li>naviguer avec des synthèses vocales ou des plages braille (notamment utilisées par les internautes aveugles ou malvoyants)</li>
                    <li>naviguer sans utiliser la souris, avec le clavier uniquement ou via un écran tactile.</li>
                </ul>
            </div>
        </section>

        <!-- Déclaration et État de conformité -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">État de conformité</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    <strong>ADA Location</strong> s'engage à rendre ses services accessibles, conformément à l'article 47 de la loi n° 2005-102 du 11 février 2005.
                </p>
                <p>
                    Cette déclaration d'accessibilité s'applique au site <strong>ADA Location</strong> (ada.fr). Elle a été réalisée récemment sur la base des contenus disponibles.
                </p>
                <div class="bg-red-50 text-red-900 p-6 rounded-2xl border border-red-100 my-6">
                    <p class="font-bold">
                        Le site ADA Location est actuellement <span class="uppercase">non conforme</span> vis-à-vis du Référentiel général d'amélioration de l'accessibilité (RGAA), version en vigueur.
                    </p>
                    <p class="text-sm mt-2">
                        L'audit de conformité réalisé en auto-évaluation sur un échantillon de 8 pages, révèle que 48% des critères sont respectés.
                    </p>
                </div>
            </div>
        </section>

        <!-- Contenus non accessibles -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Contenus non accessibles</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>Malgré nos efforts, certains contenus sont inaccessibles. Vous trouverez ci-dessous une liste des limitations connues et des solutions potentielles :</p>
                
                <ul class="space-y-4 mt-6 pl-0 list-none">
                    <li class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <strong class="text-gray-900 block mb-2">Alternatives textuelles manquantes</strong>
                        <p class="text-sm">Le logo d'ADA Location n'a pas une alternative textuelle assez pertinente pour en comprendre la fonction ("Accueil") pour les utilisateurs de technologies d'assistance. Nous monitorons le code pour une correction prochaine.</p>
                    </li>
                    <li class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <strong class="text-gray-900 block mb-2">Ordre des tabulations</strong>
                        <p class="text-sm">Certains menus déroulants ne permettent pas de sortir avec la touche "Esc", ce qui gêne la navigation au clavier. Nous prévoyons un correctif rapidement.</p>
                    </li>
                    <li class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <strong class="text-gray-900 block mb-2">Indication visuelle à la prise de focus</strong>
                        <p class="text-sm">Certains liens ou items du menu principal n'ont pas d'indication visuelle à la prise de focus au clavier (contour), ne permettant pas de savoir s'ils sont cliquables.</p>
                    </li>
                    <li class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <strong class="text-gray-900 block mb-2">Navigation au clavier</strong>
                        <p class="text-sm">Certains éléments cliquables ne sont pas accessibles avec les touches "Entrée" ou "Barre d'espace", notamment l'accès au menu principal sur mobile (burger menu).</p>
                    </li>
                    <li class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <strong class="text-gray-900 block mb-2">Gestion des erreurs</strong>
                        <p class="text-sm">Certains champs de formulaire en erreur (ex: réservation) ne sont pas vocalisés pour les utilisateurs de technologies d'assistance.</p>
                    </li>
                    <li class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <strong class="text-gray-900 block mb-2">Multimédia</strong>
                        <p class="text-sm">Absence de transcription textuelle ou audio pour les vidéos de présentation des véhicules.</p>
                    </li>
                </ul>
                <p class="mt-6 text-sm text-gray-500 italic">Merci d'utiliser le formulaire de contact si vous rencontrez un problème bloquant.</p>
            </div>
        </section>

        <!-- Droit à la compensation -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Droit à la compensation</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    En vertu de l'article 11 de la loi de février 2005, la personne handicapée a droit à la compensation des conséquences de son handicap, quelles que soient l'origine et la nature de sa déficience, son âge ou son mode de vie.
                </p>
                <p>
                    De ce fait, chaque organisme a l'obligation de prendre les moyens nécessaires afin de donner accès, dans un délai raisonnable, aux informations et fonctionnalités recherchées par la personne handicapée, que le contenu fasse l'objet d'une dérogation ou non.
                </p>
            </div>
        </section>

        <!-- Technologies et Outils -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Établissement de la déclaration</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>Cette déclaration a été mise à jour en 2026. Elle sera réévaluée à l'issue d'un audit complet.</p>
                
                <h3 class="text-xl font-bold text-gray-900 mt-6 mb-3">Pages vérifiées</h3>
                <ul class="list-disc pl-5 space-y-1">
                    <li><a href="{{ route('home') }}" class="text-emerald-600 hover:underline">Accueil</a></li>
                    <li><a href="{{ route('contact') }}" class="text-emerald-600 hover:underline">Contact</a></li>
                    <li><a href="{{ route('mentions-legales') }}" class="text-emerald-600 hover:underline">Mentions légales</a></li>
                    <li><a href="{{ route('politique-confidentialite') }}" class="text-emerald-600 hover:underline">Politique de confidentialité</a></li>
                </ul>

                <h3 class="text-xl font-bold text-gray-900 mt-6 mb-3">Technologies et Outils utilisés</h3>
                <ul class="list-disc pl-5 space-y-1">
                    <li>HTML5, CSS3 (TailwindCSS), JavaScript</li>
                    <li>Lecteurs d'écran : JAWS 2020</li>
                    <li>Navigateur : Google Chrome</li>
                    <li>Outils d'audit : AxeDevTools, WebDeveloper, WCAG Color Contrast Checker, Arc ToolKit</li>
                </ul>
            </div>
        </section>

        <!-- Recours et Contact -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Retour d'information et contact</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    Si vous rencontrez une difficulté d'accès à un contenu ou à une fonctionnalité du site, vous pouvez contacter ADA Location afin d'obtenir une alternative accessible ou le contenu sous une autre forme.
                </p>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 mt-2 text-emerald-600 font-bold hover:text-emerald-700">
                    Aller au formulaire de contact <i class="fa-solid fa-arrow-right"></i>
                </a>

                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-3">Voie de recours</h3>
                <p>
                    Cette procédure est à utiliser dans le cas suivant : vous avez signalé au responsable du site internet un défaut d'accessibilité qui vous empêche d'accéder à un contenu ou à un des services du portail et vous n'avez pas obtenu de réponse satisfaisante.
                </p>
                <ul class="list-none space-y-4 mt-4 pl-0">
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-gray-400"></i>
                        <span>Écrire un message au <a href="https://formulaire.defenseurdesdroits.fr/" target="_blank" class="text-emerald-600 hover:underline">Défenseur des droits</a></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-user-shield text-gray-400"></i>
                        <span>Contacter <a href="https://www.defenseurdesdroits.fr/saisir/delegues" target="_blank" class="text-emerald-600 hover:underline">le délégué du Défenseur des droits de votre région</a></span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-paper-plane text-gray-400 mt-1"></i>
                        <span>Envoyer un courrier par la poste (gratuit, ne pas mettre de timbre) :<br>
                        <strong>Défenseur des droits</strong><br>
                        Réponse 71120<br>
                        75342 Paris CEDEX 07</span>
                    </li>
                </ul>
            </div>
        </section>

    </div>
</div>
@endsection
