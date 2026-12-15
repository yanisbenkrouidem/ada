@extends('layouts.app')

@section('title', 'Politique de confidentialité - ADA Location')

@section('content')
<!-- Hero Section Minimaliste -->
<div class="bg-gray-50 pt-32 pb-16 lg:pt-40 lg:pb-20 border-b border-gray-100">
    <div class="container mx-auto px-6 max-w-4xl">
        <span class="text-xs font-bold uppercase tracking-[0.3em] text-emerald-600 mb-4 block">
            Données personnelles
        </span>
        <h1 class="text-4xl lg:text-6xl font-bold text-gray-900 mb-6 tracking-tight">
            Politique de confidentialité
        </h1>
        <p class="text-lg text-gray-600 leading-relaxed">
            Conscient de la valeur des données à caractère personnel de ses clients, ADA Location s'engage à proposer des services numériques de confiance basés sur la sécurité de ses systèmes d'information et la protection de vos données.
        </p>
    </div>
</div>

<!-- Contenu principal -->
<div class="container mx-auto px-6 py-16 max-w-4xl">
    
    <div class="space-y-16">
        
        <!-- Intro & Bases légales -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Protection des données à caractère personnel</h2>
            
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    Les développements qui suivent constituent la politique de protection des données d'ADA Location pour l'ensemble de ses services de réservation et relation client.
                </p>
                <p>
                    Afin de garantir un accueil et un suivi de qualité, les informations recueillies font l'objet d'un enregistrement et d'un traitement informatique. Seules les personnes dûment habilitées par ADA Location ont accès aux informations confiées lors de votre prise de contact ou réservation.
                </p>
                <p>
                    La durée de conservation des informations n'excédera pas 2 ans après votre dernière activité, sauf en cas de location effective où la durée de conservation est alignée sur nos obligations comptables et légales.
                </p>

                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-4">Bases légales du traitement</h3>
                <p>
                    Le traitement de données personnelles mis en œuvre par nos formulaires est basé sur les nécessités de service. Chaque formulaire limite la collecte des données personnelles au strict nécessaire :
                </p>
                <ul class="list-none space-y-4 mt-4 pl-0">
                    <li class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <strong class="text-gray-900 block mb-1">Gestion de la newsletter</strong>
                        <span class="text-sm">Base légale : Le consentement</span>
                    </li>
                    <li class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <strong class="text-gray-900 block mb-1">Gestion des demandes d'exercice de droit</strong>
                        <span class="text-sm">Base légale : Une obligation légale</span>
                    </li>
                    <li class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <strong class="text-gray-900 block mb-1">Gestion des demandes de contact et réservation</strong>
                        <span class="text-sm">Base légale : L'intérêt légitime et/ou l'exécution d'un contrat</span>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Vos droits -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Vos droits sur les données vous concernant</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    Vous pouvez accéder aux données vous concernant, vous opposer au traitement de ces données, les faire rectifier ou les faire effacer. Vous disposez également d'un droit à la limitation du traitement de vos données. Vous pouvez retirer à tout moment votre consentement.
                </p>
                
                <div class="bg-emerald-50 text-emerald-900 p-6 rounded-2xl border border-emerald-100 my-6">
                    <p class="font-bold mb-2">Pour exercer vos droits :</p>
                    <p class="mb-2">Par email : <a href="mailto:dpo@ada.fr" class="text-emerald-700 hover:underline">dpo@ada.fr</a></p>
                    <p>Par courrier postal :<br>
                    <strong>ADA Location SA</strong><br>
                    A l'attention du Délégué à la Protection des Données<br>
                    22 Rue des Archives<br>
                    75004 Paris
                    </p>
                </div>

                <p class="text-sm text-gray-500">
                    Si vous estimez, après nous avoir contactés, que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL (Commission Nationale de l'Informatique et des Libertés).
                </p>
            </div>
        </section>

        <!-- Newsletter & Pixels -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Newsletter & Outils de suivi</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    Les informations recueillies via le formulaire d'inscription à la newsletter (nom, prénom, adresse e-mail) sont traitées par ADA Location afin de gérer votre abonnement. Ce traitement est fondé sur votre consentement. Les données sont conservées pendant la durée de votre abonnement.
                </p>
                <h3 class="text-xl font-bold text-gray-900 mt-6 mb-3">Consentement aux pixels de suivi</h3>
                <p>
                    Dans le cadre de l'envoi de la newsletter, nous utilisons des outils de suivi intégrés à nos emails (« pixels de suivi »). Il s'agit d'un élément graphique de 1x1 pixel permettant de savoir si vos emails sont ouverts, quels liens sont consultés, et sur quel type d'appareil. Ces informations nous permettent de mieux comprendre vos attentes et d'améliorer nos offres de location.
                </p>
                <p>
                    Votre consentement est demandé lors de l'inscription : votre choix n'a aucun impact sur la réception de la newsletter, et vous pouvez le modifier à tout moment.
                </p>
            </div>
        </section>

        <!-- Cookies -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Gestion des Cookies</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    Pour assurer le bon fonctionnement de ce site, nous enregistrons de petits fichiers (cookies) sur votre appareil. Le site ada.fr dépose 3 types de cookies :
                </p>

                <h3 class="text-xl font-bold text-gray-900 mt-6 mb-3">1. Cookies internes nécessaires</h3>
                <p>Ils permettent au site de fonctionner de manière optimale. Vous pouvez vous y opposer via votre navigateur, mais votre expérience risque d'être dégradée.</p>
                
                <div class="overflow-x-auto mt-4">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="py-3 pr-4 font-bold text-gray-900">Nom du cookie</th>
                                <th class="py-3 px-4 font-bold text-gray-900">Finalité</th>
                                <th class="py-3 pl-4 font-bold text-gray-900">Durée de conservation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gray-100">
                                <td class="py-3 pr-4">tarteaucitron</td>
                                <td class="py-3 px-4">Recueil du consentement à l'utilisation des cookies</td>
                                <td class="py-3 pl-4">12 mois</td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <td class="py-3 pr-4">laravel_session</td>
                                <td class="py-3 px-4">Utilisation du site et connexion (anonyme/sécurisé)</td>
                                <td class="py-3 pl-4">Fin de session</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-3">2. Cookies de mesure d'audience</h3>
                <p>
                    Afin d'améliorer l'expérience utilisateur sur notre site, nous mesurons son audience. Les données collectées fournissent uniquement des statistiques anonymes de fréquentation (pages vues, fréquence de retour).
                </p>

                <h3 class="text-xl font-bold text-gray-900 mt-8 mb-3">3. Cookies tiers (Interactivité)</h3>
                <p>
                    Le site s'appuie sur certains services tiers (Boutons réseaux sociaux, Google Maps, etc.). Lors de votre première visite, un bandeau vous invite à indiquer votre choix. Vous pouvez à tout moment paramétrer vos cookies via l'outil de gestion situé en bas de page.
                </p>
            </div>
        </section>

        <!-- Les 10 Principes -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Nos 10 Principes d'Engagement</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">1. Responsabilité</h4>
                    <p class="text-sm text-gray-600">ADA Location est responsable des traitements qu'elle met en œuvre et se conforme au RGPD.</p>
                </div>
                
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">2. Finalités et destinataires</h4>
                    <p class="text-sm text-gray-600">Les données collectées le sont pour des finalités légitimes, explicites et avec une durée de vie limitée.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">3. Légalité</h4>
                    <p class="text-sm text-gray-600">Les traitements sont fondés sur l'obligation légale, l'exécution d'un contrat ou le consentement.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">4. Limitation de la collecte</h4>
                    <p class="text-sm text-gray-600">Nous ne collectons que les données strictement nécessaires à nos services de location.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">5. Limitation de conservation</h4>
                    <p class="text-sm text-gray-600">Les durées de conservation n'excèdent pas l'atteinte des finalités visées.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">6. Sécurité des données</h4>
                    <p class="text-sm text-gray-600">Mise en œuvre de mesures techniques et organisationnelles pour garantir confidentialité et intégrité.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">7. Droits d'accès</h4>
                    <p class="text-sm text-gray-600">Nous facilitons l'exercice de vos droits (accès, rectification, effacement) sous un délai légal d'un mois.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">8. Transparence</h4>
                    <p class="text-sm text-gray-600">Information claire, concise et transparente via la présente politique de confidentialité.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">9. Gouvernance</h4>
                    <p class="text-sm text-gray-600">Tenue à jour de l'inventaire des traitements et sensibilisation régulière de nos agents.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <h4 class="font-bold text-gray-900 mb-2">10. Contrôle et respect</h4>
                    <p class="text-sm text-gray-600">Notre Délégué à la Protection des Données (DPO) veille en continu au respect de ces engagements.</p>
                </div>

            </div>
        </section>

    </div>
</div>
@endsection
