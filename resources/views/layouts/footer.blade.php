<footer class="w-full font-sans mt-auto">
    <!-- TOP SECTION -->
    <div class="w-full bg-[#BCE3D8] py-24 px-6">
        <div class="max-w-[1400px] mx-auto flex flex-col md:flex-row items-center justify-center gap-10">
            <a href="#" class="border-2 border-black text-black text-xl px-16 py-6 rounded-lg hover:bg-black hover:text-[#BCE3D8] transition-all duration-300 font-semibold hover:-translate-y-1 hover:shadow-xl">
                Je souhaite des renseignements
            </a>
            <a href="#" class="border-2 border-black text-black text-xl px-16 py-6 rounded-lg hover:bg-black hover:text-[#BCE3D8] transition-all duration-300 font-semibold hover:-translate-y-1 hover:shadow-xl">
                Inscrivez-vous à la newsletter
            </a>
            
            <div class="flex items-center gap-10 ml-6">
                <a href="#" class="relative group pb-2 text-black opacity-80 hover:opacity-100 transition-all duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-black after:scale-x-0 group-hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center">
                    <i class="fa-brands fa-facebook-f text-2xl"></i>
                </a>
                <a href="#" class="relative group pb-2 text-black opacity-80 hover:opacity-100 transition-all duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-black after:scale-x-0 group-hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center">
                    <!-- Utilisation du nouveau logo X (Twitter) -->
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 1200 1227" xmlns="http://www.w3.org/2000/svg">
                        <path d="M714.163 519.284L1160.89 0H1055.03L667.137 450.887L357.328 0H0L468.492 681.821L0 1226.37H105.866L515.491 750.218L842.672 1226.37H1200L714.137 519.284H714.163ZM569.165 687.828L521.697 619.934L144.011 79.6944H306.615L611.412 515.685L658.88 583.579L1055.08 1150.3H892.476L569.165 687.854V687.828Z"/>
                    </svg>
                </a>
                <a href="#" class="relative group pb-2 text-black opacity-80 hover:opacity-100 transition-all duration-300 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-black after:scale-x-0 group-hover:after:scale-x-100 after:transition-transform after:duration-300 after:origin-center">
                    <i class="fa-brands fa-instagram text-2xl"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- BOTTOM SECTION -->
    <div class="w-full bg-[#1C1C1C] relative flex items-stretch min-h-[100px]">
        <div class="flex-1 flex flex-col xl:flex-row items-center justify-between px-6 py-6 xl:py-0 gap-6 xl:gap-10 max-w-[1600px] mx-auto w-full pr-[100px]">
            
            <!-- Left Logo area -->
            <div class="flex items-center gap-6 shrink-0">
                <!-- Imitation du logo de l'image avec ADA -->
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/ADAlogo1.png') }}" alt="ADA" class="h-6 brightness-0 invert">
                </div>
            </div>

            <!-- Middle Links -->
            <div class="flex flex-wrap justify-center items-center gap-x-8 gap-y-3 text-white text-xs flex-1 font-light tracking-wide">
                <a href="{{ route('conditions-generales') }}" class="hover:underline">Conditions générales</a>
                <a href="{{ route('contact') }}" class="hover:underline">Contact</a>
                <a href="{{ route('plan-du-site') }}" class="hover:underline">Plan du site</a>

                <a href="{{ route('mentions-legales') }}" class="hover:underline">Mentions légales</a>
                <a href="{{ route('politique-confidentialite') }}" class="hover:underline">Politique de confidentialité</a>
                <a href="{{ route('accessibilite') }}" class="hover:underline text-gray-400">Accessibilité : non conforme</a>
                <a href="#" class="hover:underline">Gestion des cookies</a>
            </div>

        </div>

        <!-- Right scroll top button -->
        <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="w-[100px] bg-white flex items-center justify-center hover:bg-gray-100 transition-colors border border-black focus:outline-none shrink-0 group relative" style="position: absolute; right: 0; top: 0; bottom: 0;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="transform transition-transform duration-300 group-hover:-translate-y-1">
                <path d="M18 15l-6-6-6 6"/>
                <!-- Stem extends on hover -->
                <path d="M12 9v12" class="opacity-0 group-hover:opacity-100 transition-all duration-300 transform origin-top scale-y-0 group-hover:scale-y-100" />
            </svg>
        </button>
    </div>
</footer>