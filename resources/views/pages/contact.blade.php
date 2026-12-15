@extends('layouts.app')

@section('title', 'Contactez-nous - ADA Location')

@section('content')
<!-- Hero Section -->
<div class="relative bg-black text-white pt-32 pb-24 lg:pt-40 lg:pb-32 overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute inset-0 z-0 opacity-20">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-emerald-500 blur-[100px]"></div>
        <div class="absolute bottom-0 left-0 w-1/2 h-64 rounded-full bg-blue-500 blur-[120px]"></div>
    </div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 mb-6 transform transition hover:scale-105 duration-300">
                <i class="fa-solid fa-headset text-emerald-400 text-sm"></i>
                <span class="text-xs font-semibold tracking-wider uppercase text-white/90">Service Client 24/7</span>
            </div>
            <h1 class="text-5xl lg:text-7xl font-bold mb-6 tracking-tight">
                Comment pouvons-nous vous <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-300">aider ?</span>
            </h1>
            <p class="text-lg lg:text-xl text-gray-300 leading-relaxed max-w-2xl">
                Que vous ayez une question sur une réservation, besoin d'assistance sur la route, ou envie de rejoindre notre réseau de franchisés, notre équipe est à votre écoute.
            </p>
        </div>
    </div>
</div>

<!-- Main Content Area -->
<div class="relative z-20 -mt-10 lg:-mt-16 container mx-auto px-6 pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Contact Information Cards -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Card 1 -->
            <div class="bg-white rounded-2xl shadow-xl shadow-black/5 p-8 border border-gray-100 hover:-translate-y-1 transition-transform duration-300 group">
                <div class="w-14 h-14 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Assistance & Réservation</h3>
                <p class="text-gray-500 mb-6 text-sm">Notre équipe est disponible du lundi au samedi, de 8h à 20h.</p>
                <a href="tel:+33184884242" class="inline-flex items-center gap-2 text-emerald-600 font-semibold hover:text-emerald-700">
                    <span class="text-lg">01 84 88 42 42</span>
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl shadow-xl shadow-black/5 p-8 border border-gray-100 hover:-translate-y-1 transition-transform duration-300 group">
                <div class="w-14 h-14 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Par Email</h3>
                <p class="text-gray-500 mb-6 text-sm">Nous répondons généralement en moins de 2 heures ouvrées.</p>
                <a href="mailto:contact@ada.fr" class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:text-blue-700">
                    <span class="text-lg">contact@ada.fr</span>
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-2xl shadow-xl shadow-black/5 p-8 border border-gray-100 hover:-translate-y-1 transition-transform duration-300 group">
                <div class="w-14 h-14 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-purple-600 group-hover:text-white transition-all duration-300">
                    <i class="fa-solid fa-building"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Siège Social</h3>
                <p class="text-gray-500 mb-6 text-sm">ADA Location SA<br>22 Rue des Archives<br>75004 Paris, France</p>
                <a href="#" class="inline-flex items-center gap-2 text-purple-600 font-semibold hover:text-purple-700">
                    <span class="text-base">Voir sur la carte</span>
                    <i class="fa-solid fa-location-dot text-sm"></i>
                </a>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-2xl shadow-black/5 p-8 lg:p-12 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-emerald-50 to-transparent rounded-bl-full opacity-50 pointer-events-none"></div>
                
                <div class="relative z-10">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Envoyez-nous un message</h2>
                    <p class="text-gray-500 mb-8">Remplissez le formulaire ci-dessous. Les champs marqués d'un astérisque (*) sont obligatoires.</p>

                    <form action="#" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nom -->
                            <div class="space-y-2">
                                <label for="nom" class="block text-sm font-medium text-gray-700">Nom complet *</label>
                                <input type="text" id="nom" name="nom" required 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none"
                                    placeholder="Jean Dupont">
                            </div>

                            <!-- Email -->
                            <div class="space-y-2">
                                <label for="email" class="block text-sm font-medium text-gray-700">Adresse email *</label>
                                <input type="email" id="email" name="email" required 
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none"
                                    placeholder="jean.dupont@email.com">
                            </div>
                        </div>

                        <!-- Sujet -->
                        <div class="space-y-2">
                            <label for="sujet" class="block text-sm font-medium text-gray-700">Sujet de votre demande *</label>
                            <select id="sujet" name="sujet" required 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none appearance-none">
                                <option value="" disabled selected>Sélectionnez un sujet...</option>
                                <option value="reservation">Une réservation en cours</option>
                                <option value="devis">Demande de devis (Entreprise/Événement)</option>
                                <option value="reclamation">Service client & Réclamation</option>
                                <option value="franchise">Devenir franchisé ADA</option>
                                <option value="autre">Autre demande</option>
                            </select>
                        </div>

                        <!-- Message -->
                        <div class="space-y-2">
                            <label for="message" class="block text-sm font-medium text-gray-700">Votre message *</label>
                            <textarea id="message" name="message" rows="5" required 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all outline-none resize-none"
                                placeholder="Détaillez votre demande ici..."></textarea>
                        </div>
                        
                        <!-- Checkbox RGPD -->
                        <div class="flex items-start gap-3">
                            <div class="flex items-center h-5">
                                <input id="rgpd" type="checkbox" required class="w-4 h-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                            </div>
                            <div class="text-sm">
                                <label for="rgpd" class="font-medium text-gray-700">J'accepte la politique de confidentialité</label>
                                <p class="text-gray-500">En soumettant ce formulaire, j'accepte que mes données soient exploitées dans le cadre de ma demande de contact.</p>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full md:w-auto inline-flex justify-center items-center gap-2 px-8 py-4 rounded-xl bg-black text-white font-bold hover:bg-gray-900 focus:ring-4 focus:ring-gray-200 transition-all transform hover:-translate-y-0.5 relative overflow-hidden group">
                            <span class="relative z-10">Envoyer le message</span>
                            <i class="fa-solid fa-paper-plane relative z-10 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                            <div class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-emerald-400 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section alternative -->
<div class="bg-gray-50 py-24 border-t border-gray-100">
    <div class="container mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Questions fréquentes</h2>
            <p class="text-gray-600">Trouvez rapidement une réponse à vos questions avant même de nous contacter.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-circle-question text-emerald-500"></i>
                    Quels documents faut-il pour louer ?
                </h4>
                <p class="text-gray-600 text-sm">Vous devez présenter votre permis de conduire original valide, une pièce d'identité et une carte bancaire au même nom pour la caution.</p>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-circle-question text-emerald-500"></i>
                    Quel est le montant de la caution ?
                </h4>
                <p class="text-gray-600 text-sm">Le montant dépend de la catégorie du véhicule loué. Il est indiqué lors de votre réservation en ligne et ne sera pas débité (simple pré-autorisation).</p>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-circle-question text-emerald-500"></i>
                    Puis-je annuler ma réservation ?
                </h4>
                <p class="text-gray-600 text-sm">Oui, l'annulation est gratuite jusqu'à 48h avant le départ. Passé ce délai, des frais peuvent s'appliquer selon nos CGV.</p>
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-900 mb-2 flex items-center gap-2">
                    <i class="fa-solid fa-circle-question text-emerald-500"></i>
                    Proposez-vous la location en aller-simple ?
                </h4>
                <p class="text-gray-600 text-sm">Absolument ! Notre réseau de 1000 agences vous permet de louer un véhicule dans une ville et de le restituer dans une autre agence ADA.</p>
            </div>
        </div>
    </div>
</div>
@endsection
