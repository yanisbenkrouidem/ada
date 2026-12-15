@extends('layouts.app')

@section('title', 'Mentions légales - ADA Location')

@section('content')
<!-- Hero Section Minimaliste -->
<div class="bg-gray-50 pt-32 pb-16 lg:pt-40 lg:pb-20 border-b border-gray-100">
    <div class="container mx-auto px-6 max-w-4xl">
        <span class="text-xs font-bold uppercase tracking-[0.3em] text-emerald-600 mb-4 block">
            Informations juridiques
        </span>
        <h1 class="text-4xl lg:text-6xl font-bold text-gray-900 mb-6 tracking-tight">
            Mentions légales
        </h1>
        <p class="text-lg text-gray-600 leading-relaxed">
            Vous êtes sur le site web officiel d'ADA Location. Veuillez consulter les informations légales ci-dessous.
            Pour toute remarque concernant le site, vous pouvez nous contacter via notre <a href="{{ route('contact') }}" class="text-emerald-600 hover:underline">formulaire de contact</a>.
        </p>
    </div>
</div>

<!-- Contenu des mentions légales -->
<div class="container mx-auto px-6 py-16 max-w-4xl">
    
    <div class="space-y-16">
        
        <!-- Édition -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Édition</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Éditeur du site</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Le présent site est édité par :<br><br>
                        <strong>ADA Location SA</strong><br>
                        22, rue des Archives<br>
                        75004 Paris<br>
                        Capital social : 15 000 000 €<br>
                        RCS Paris B 383 621 547
                    </p>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Directeur de la publication</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Jean Dupont, Directeur Général d'ADA Location
                    </p>
                    
                    <h3 class="text-xl font-semibold text-gray-900 mb-2 mt-8">Conception et réalisation</h3>
                    <p class="text-gray-600 leading-relaxed">
                        <strong>Agence Digitale ADA</strong><br>
                        En interne<br>
                        Tél : 01 84 88 42 42
                    </p>
                </div>
            </div>
        </section>

        <!-- Hébergement -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Hébergement du site</h2>
            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                <p class="text-gray-600 leading-relaxed">
                    L'hébergeur pour le compte d'ADA Location est :<br><br>
                    <strong>Infomaniak Network SA</strong><br>
                    IDE : CHE-103.167.648<br>
                    N° TVA : CHE-103.167.648 TVA<br>
                    Siège social : Rue Eugène-Marziano 25, 1227 Genève - Suisse
                </p>
            </div>
        </section>

        <!-- Droits d'auteur -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Droits d'auteur – Copyright</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    L'ensemble de ce site relève de la législation française et internationale sur le droit d'auteur et la propriété intellectuelle. Tous les droits de reproduction sont réservés, y compris les documents téléchargeables et les représentations iconographiques et photographiques.
                </p>
                <p>
                    La reproduction de tout ou partie de ce site sur un support électronique, quel qu'il soit, est formellement interdite, sauf autorisation expresse du directeur de la publication.
                </p>
                <p>
                    La reproduction des textes de ce site sur un support papier est possible pour une utilisation personnelle ou à titre pédagogique sous certaines conditions :
                </p>
                <ul class="list-disc pl-5 space-y-2 mt-4">
                    <li>Gratuité de la diffusion ;</li>
                    <li>Respect de l'intégrité des documents reproduits : pas de modification ni d'altération d'aucune sorte ;</li>
                    <li>Citation claire et visible de la source d'information sous la forme suivante, par exemple : <em>« Ce document provient du site internet d'ADA Location : ada.fr »</em>.</li>
                </ul>
                <p class="mt-4">
                    L'adresse internet doit impérativement figurer dans la référence. Pour d'autres utilisations, veuillez nous consulter.
                </p>
                <p>
                    La reproduction des textes, tableaux, graphiques, photos... de ce site sur un support papier ou électronique est interdite :
                </p>
                <ul class="list-disc pl-5 space-y-2 mt-4">
                    <li>Dans un but commercial ou de distribution.</li>
                    <li>Par extraction répétée ou systématique d'élément protégé ou non du site lui causant un préjudice quelconque.</li>
                    <li>Par le mécanisme de liens. Spécialement lors de la présentation d'une page du site ada.fr dans des cadres ou "frame" n'appartenant pas au site ada.fr grâce aux techniques de "Framing" ou l'utilisation d'un élément dans un site extérieur grâce à la technique du "In line linking".</li>
                </ul>
            </div>
        </section>

        <!-- Modification du site -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Modification du site</h2>
            <p class="text-gray-600 leading-relaxed">
                L'équipe éditoriale se réserve le droit de modifier ou de corriger le contenu de ce site et de cette mention légale à tout moment et ceci sans préavis.
            </p>
        </section>

        <!-- Communications des utilisateurs -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Communications des utilisateurs</h2>
            <p class="text-gray-600 leading-relaxed">
                Il vous est expressément interdit d'enregistrer ou de transmettre dans et vers ce site, des communications illégales, menaçantes, insultantes, diffamatoires, obscènes, pornographiques ou contrevenant à des lois nationales, européennes ou internationales, quel que soit le moyen utilisé (courrier électronique, formulaire de contact...).
            </p>
        </section>

        <!-- Liens vers d'autres sites -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Liens vers d'autres sites Internet</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    Les liens vers d'autres sites Internet présents sur ce site sont fournis exclusivement pour vous fournir une information la plus complète. Si vous utilisez ces liens, vous quitterez le site ada.fr. ADA Location a vérifié la page pointée par le lien actif mais il ne contrôle ni n'est responsable de ces sites ou de leur contenu.
                </p>
                <p>
                    Pour cette raison, ADA Location décline toute responsabilité concernant ces sites ou les informations y figurant, les logiciels ou autres documents qui s'y trouvent ou concernant les conséquences de leur utilisation. Si vous décidez d'accéder à des sites externes reliés à notre site, vous le faites sous votre entière responsabilité.
                </p>
            </div>
        </section>

        <!-- Exonération de responsabilité -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Exonération de responsabilité</h2>
            <div class="prose prose-gray max-w-none text-gray-600">
                <p>
                    Il appartient à l'utilisateur de ce site de prendre toutes les mesures appropriées de façon à protéger ses propres données et/ou logiciels de contamination par d'éventuels virus circulant sur le réseau Internet.
                </p>
                <p>
                    ADA Location ne pourra être tenu responsable des dommages directs ou indirects résultant de l'usage de son site Internet ou d'autres sites qui lui sont liés, notamment du fait de non-accès à son site, de dysfonctionnements liés au réseau Internet, à l'hébergeur du site ou l'hébergeur d'une partie du site ou d'interruption de service pour cause de maintenance ou de mise à jour.
                </p>
            </div>
        </section>

        <!-- Droit applicable -->
        <section class="space-y-6">
            <h2 class="text-3xl font-bold text-gray-900 pb-4 border-b border-gray-200">Droit applicable</h2>
            <p class="text-gray-600 leading-relaxed font-medium">
                Le présent site est soumis au droit français.
            </p>
        </section>

    </div>
</div>
@endsection
