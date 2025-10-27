<div class="bg-gray-100 border-b border-gray-200">
  <div 
      x-data="{
        alerts: @js($alerts),
        index: 0,
        interval: null,
        start() {
          this.interval = setInterval(() => {
            this.index = (this.index + 1) % this.alerts.length;
          }, 2000); // 2 seconds
        },
        stop() {
          clearInterval(this.interval);
        }
      }"
      x-init="start()"
      @mouseenter="stop()"
      @mouseleave="start()"
    class="px-4 md:px-10 2xl:px-64 flex items-center justify-between py-2"
  >
      <div class="flex items-center flex-shrink-0 mr-4 border-r border-gray-300 border-h pr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell-ring-icon lucide-bell-ring"><path d="M10.268 21a2 2 0 0 0 3.464 0"/><path d="M22 8c0-2.3-.8-4.3-2-6"/><path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/><path d="M4 2C2.8 3.7 2 5.7 2 8"/></svg>
        <span class="ml-2 text-sm font-semibold text-gray-800">Important Updates</span>
      </div>
      <div class="flex-1 text-center overflow-hidden relative h-10">
          <template x-for="(alert, i) in alerts" :key="i">
              <a 
                  x-show="index === i" 
                  x-transition:enter="transition ease-out duration-500"
                  x-transition:enter-start="opacity-0 translate-y-4"
                  x-transition:enter-end="opacity-100 translate-y-0"
                  x-transition:leave="transition ease-in duration-500"
                  x-transition:leave-start="opacity-100 translate-y-0"
                  x-transition:leave-end="opacity-0 -translate-y-4"
                  :href="alert.url" 
                  class="absolute inset-0 flex flex-col items-center justify-center text-sm text-gray-700 hover:text-orange-600"
              >
                  <span x-text="alert.title"></span>
                  <span x-text="alert.date" class="text-xs text-gray-500 mt-0.5"></span>
              </a>
          </template>
      </div>

      <div class="adress hidden md:flex md:items-start md:space-x-6 flex-shrink-0 2xl:flex  flex-col 2xl:flex-row 2xl:items-center 2xl:space-x-2 flex-shrink-0 border-l border-gray-300 border-h pl-4">
        <a href="tel:+1234567890" class="flex items-center text-xs text-gray-600 hover:text-gray-800">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone-icon lucide-phone"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg>
          +257 61 20 30 05
        </a>
        
        <span class="flex items-center text-xs text-gray-600 hover:text-gray-800">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-4 mr42 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin-icon lucide-map-pin"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
          Ca
      </span>
  </div>
</div>