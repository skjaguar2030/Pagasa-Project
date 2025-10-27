<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
  <livewire:aler-ticker />
  <livewire:navbar />
  <div>
    <div class="md:h-svh relative overflow-hidden flex items-center place-content-center" style="background-image: url('{{ asset('images/asset-airplane-bg-2.jpg') }}'); background-size: cover; background-position: center;">
      <div class="w-full">
        <div class="px-4 md:px-10 2xl:px-64 py-10 md:py-0">
          <div class="flex flex-col lg:flex-row items-center justify-between">
            {{-- Left Content --}}
            <div>
              <div>
                <h1 class="text-5xl md:text-7xl 2xl:text-[80px] font-bold text-white tracking-tight letting-tight">
                  Work beyond borders with <span class="text-sky-500">Pagasa</span>
                </h1>
                <p class="text-lg text-white py-5 md:py-8 leading-relaxed">
                  Nous sommes spécialisés dans le recrutement et le placement de travailleurs migrants vers l’étranger.
                  Des solutions RH sur mesure, adaptées aux défis du terrain, et des stratégies innovantes dans un monde en constante évolution.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                  <a href="#" class="inline-flex items-center justify-center px-6 py-3 border-2 border-sky-500 text-sky-500 font-semibold rounded-lg hover:border-sky-600 hover:bg-sky-50 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-handshake-icon lucide-handshake"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg>
                    CONSULTATION
                  </a>
                  <a href="#" class="inline-flex items-center justify-center px-6 py-3 border-2 border-gray-300 text-white font-semibold rounded-lg hover:border-gray-300 hover:bg-sky-500 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scroll-text-icon lucide-scroll-text"><path d="M15 12h-5"/><path d="M15 8h-5"/><path d="M19 17V5a2 2 0 0 0-2-2H4"/><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"/></svg>
                    RFERENCE
                  </a>
                </div>
              </div>
            </div>
            {{-- Right Content - Astronaut Illustration --}}
            <div class="lg:w-1/2 flex justify-center">
              {{-- <img src="{{ asset('images/asset-employer-bg-side.jpg') }}" alt="Astronaut Illustration" class="w-full max-w-md lg:max-w-lg"> --}}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <livewire:spotlight-section /> 



  <livewire:employers-individuals />
  <livewire:insights />
  <livewire:footer /> 
</div>

