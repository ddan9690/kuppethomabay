<section x-data="heroCarousel()" x-init="init()" class="relative w-full overflow-hidden h-[450px] md:h-[550px]">
    <!-- Slides -->
    <template x-for="(slide, index) in slides" :key="index">
        <div x-show="current === index"
             x-transition:enter="transition-opacity duration-1000"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity duration-1000"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0 w-full h-full flex justify-center items-center">

            <!-- Image -->
            <img :src="slide.image" alt="" class="w-full h-full object-contain">

            <!-- Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/40 to-black/20"></div>

            <!-- Overlay Text -->
            <div class="absolute inset-0 flex flex-col justify-center items-center md:items-start px-6 md:px-20 text-center md:text-left">
                <h1 class="text-3xl md:text-5xl font-bold text-white mb-2 drop-shadow-lg" x-text="slide.title"></h1>
                <p class="text-base md:text-xl mb-4 leading-relaxed text-white drop-shadow-md" x-text="slide.subtitle"></p>
                <div class="flex flex-col md:flex-row gap-4">
                    <a href="#"
                       class="bg-gold hover:bg-gold-dark text-white px-5 py-2 rounded font-semibold transition">
                        Get in Touch
                    </a>
                    <a href="{{ url('/about') }}"
                       class="bg-white hover:bg-gray-light text-green px-5 py-2 rounded font-semibold transition">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </template>

    <!-- Dismissible Petition Overlay -->
    <div x-show="showPetitionOverlay"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="absolute inset-0 z-30 flex items-center justify-center md:justify-end px-4 py-6 md:px-10 bg-black/60 backdrop-blur-[2px]">
        <div class="relative w-full max-w-lg max-h-full flex flex-col bg-neutral-950/95 border border-neutral-700 text-neutral-100 p-6 md:p-7 rounded-sm shadow-2xl">
            <button type="button"
                    @click="dismissPetitionOverlay()"
                    aria-label="Close petition notice"
                    class="absolute top-3.5 right-3.5 w-8 h-8 flex items-center justify-center rounded-sm text-neutral-400 hover:text-white hover:bg-neutral-800 transition">
                &times;
            </button>

            <p class="text-[11px] uppercase tracking-[0.2em] text-amber-400 font-semibold mb-2">
                Enough Is Enough &middot; Urgent Call to Teachers
            </p>
            <h2 class="text-xl md:text-2xl font-bold text-white leading-snug mb-3 pr-8">
                Stand Together Now: Our Lives and Homes in Kabondo Kasipul Are Not Expendable
            </h2>

            <!-- Scrollable Statement -->
            <div class="overflow-y-auto pr-2 space-y-3 text-sm text-neutral-300 leading-relaxed max-h-52 md:max-h-60 border-y border-neutral-800 py-3.5 mb-5">
                <p>
                    Colleagues across Homa Bay County, this is the moment that tests our unity. Every day you walk into classrooms and compounds to shape children who are not even yours, carrying expectations that never pause for fear. Yet in Kabondo Kasipul, teachers and their families have been forced to live under the shadow of brutal killings, severe assaults, and lingering impunity.
                </p>
                <p>
                    Silence has never protected a single teacher. Sympathy posts after a burial do not lock a door at night, do not patrol an unlit corridor, and do not bring back a parent whose only fault was serving this county with honour.
                </p>
                <p>
                    We are demanding decisive, visible state action: guaranteed safety for teachers and their households, rapid-response security coordination, sustained intelligence-led patrols, and swift arrest and prosecution of every perpetrator.
                </p>
                <p class="text-white font-medium">
                    Do not stand on the sidelines while your own fraternity bleeds. Add your name, add your voice, and put our collective weight on the official KUPPET Homa Bay petition register now.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                <a href="{{ route('petitions.ringa.create') }}"
                   class="flex-1 text-center bg-white hover:bg-neutral-200 text-neutral-950 font-bold text-sm uppercase tracking-wide px-4 py-3 rounded-sm transition">
                    Sign the Petition Now
                </a>
                <button type="button"
                        @click="dismissPetitionOverlay()"
                        class="px-4 py-3 text-xs uppercase tracking-wider text-neutral-300 border border-neutral-700 hover:border-neutral-500 rounded-sm transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Navigation Dots -->
    <div class="absolute bottom-3 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20">
        <template x-for="(slide, index) in slides" :key="index">
            <button @click="goToSlide(index)"
                    :class="{'bg-gold': current === index, 'bg-white/50': current !== index}"
                    class="w-3 h-3 rounded-full transition-all"></button>
        </template>
    </div>
</section>

<script>
function heroCarousel() {
    return {
        current: 0,
        showPetitionOverlay: true,
        slides: [
            {
                image: '/assets/images/tom-odhiambo-kuppet-homabay-executive-secretary-handover.jpg',
                title: 'Welcome to KUPPET Homa Bay',
                subtitle: 'Empowering teachers and shaping the future of education'
            },
            {
                image: '/assets/images/kuppet-officials-led-by-chairman-donating-trophy.jpg',
                title: 'Supporting Co-Curricular Excellence',
                subtitle: 'KUPPET promotes holistic development through school activities'
            },
            {
                image: '/assets/images/treasurer-tembo-mwadime-presenting-trophy.jpg',
                title: 'Recognizing Outstanding Achievements',
                subtitle: 'Celebrating success and inspiring future leaders'
            }
        ],
        init() {
            this.startAutoSlide();
        },
        startAutoSlide() {
            setInterval(() => {
                this.current = (this.current + 1) % this.slides.length;
            }, 5000);
        },
        goToSlide(index) {
            this.current = index;
        },
        dismissPetitionOverlay() {
            this.showPetitionOverlay = false;
        }
    }
}
</script>