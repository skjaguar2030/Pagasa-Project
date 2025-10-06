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
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm8 10c0 1.306-.252 2.55-.707 3.676l-3.02-.604a8.04 8.04 0 0 0 0-6.144l3.02-.604A7.963 7.963 0 0 1 20 12zm-2.062-5.062-2.44.488A9.97 9.97 0 0 0 12 4c1.93 0 3.72.574 5.187 1.563zM12 20a7.963 7.963 0 0 1-3.676-.707l.604-3.02a8.04 8.04 0 0 0 6.144 0l.604 3.02A7.963 7.963 0 0 1 12 20zm-5.062-2.062 2.44-.488A9.97 9.97 0 0 0 12 20c-1.93 0-3.72-.574-5.187-1.563zM4 12c0-1.306.252-2.55.707-3.676l3.02.604a8.04 8.04 0 0 0 0 6.144l-3.02.604A7.963 7.963 0 0 1 4 12zm2.062-5.062 2.44.488A9.97 9.97 0 0 0 12 4c-1.93 0-3.72.574-5.187 1.563zM12 6a6 6 0 1 1 0 12A6 6 0 0 1 12 6z"/>
                    </svg>
                    WORK ABROAD
                  </a>
                  <a href="#" class="inline-flex items-center justify-center px-6 py-3 border-2 border-gray-300 text-sky-500 font-semibold rounded-lg hover:border-gray-400 hover:bg-gray-50 transition-all duration-200">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                    SUBSCRIBE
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

