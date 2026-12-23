import { escHTML } from '../../../../utils/escape';

const GlassMorphism = ({ title, sourceType, statusText = 'LIVE' }) => {

  return `<div class="h5ap-skin_container h5ap-relative h5ap-overflow-hidden h5ap-rounded-3xl h5ap-bg-gradient-to-br h5ap-from-white/20 h5ap-to-white/10 h5ap-backdrop-blur-xl h5ap-border h5ap-border-white/20 h5ap-p-6 h5ap-shadow-2xl">
        <div class="h5ap-absolute h5ap-inset-0 h5ap-bg-gradient-to-br h5ap-from-blue-400/10 h5ap-to-purple-600/10"></div>
        <div class="h5ap-relative h5ap-z-10">
          <div class="h5ap-flex h5ap-items-center h5ap-justify-between h5ap-mb-4">
            <div class="h5ap-flex h5ap-items-center h5ap-space-x-3">
              ${sourceType === 'stream' ? `<div class="h5ap-relative">
                <div class="h5ap-w-3 h5ap-h-3 h5ap-bg-red-500 h5ap-rounded-full h5ap-animate-pulse"></div>
                <div class="h5ap-absolute h5ap-inset-0 h5ap-w-3 h5ap-h-3 h5ap-bg-red-500 h5ap-rounded-full h5ap-animate-ping h5ap-opacity-75"></div>
              </div>
              <span class="h5ap-status-text h5ap-rounded h5ap-px-2 h5ap-text-sm h5ap-font-medium h5ap-text-gray-700 ">${escHTML(statusText)}</span>` : ``}
            </div>
            <svg xmlns="http://www.w3.org/2000/svg"  width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-radio h5ap-w-5 h5ap-h-5 h5ap-text-blue-500"><path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"></path><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"></path><circle cx="12" cy="12" r="2"></circle><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"></path><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"></path></svg>
          </div>
          <div class="h5ap-mb-4">
            <h3 class="h5ap-title h5ap-font-bold h5ap-text-lg h5ap-text-gray-800 h5ap-mb-1">${escHTML(title)}</h3>
            <div class="h5ap-overflow-hidden" >
              <p class="h5ap-text-sm h5ap-text-gray-600 h5ap-animate-pulse" data-plyr="current-track"></p>
            </div>
          </div>
          <div class="h5ap-flex h5ap-items-center h5ap-justify-between">
            <button aria-label="Play" class="h5ap-w-12 h5ap-h-12 h5ap-p-0 plyr___control h5ap-play-icon h5ap-rounded-full h5ap-bg-white/30 h5ap-backdrop-blur-sm h5ap-border h5ap-border-white/40 h5ap-flex h5ap-items-center h5ap-justify-center h5ap-hover:bg-white/40 h5ap-transition-all h5ap-duration-300 h5ap-hover:scale-105" data-plyr="play">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-play icon--not-pressed">
                    <polygon points="5 3 19 12 5 21 5 3"></polygon>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-pause icon--pressed"><rect width="4" height="16" x="6" y="4"></rect><rect width="4" height="16" x="14" y="4"></rect></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-loader-2 icon--loading h5ap-animate-spin">
                    <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                </svg>
            </button>
            <div class="h5ap-flex h5ap-items-center h5ap-gap-2">
                <button class="h5ap-leading-none h5ap-cursor-pointer h5ap-text-gray-500 h5ap-hover:bg-transparent h5ap-border-none plyr___control" aria-label="Mute" data-plyr="mute">
                <svg class="h5ap-svg-icon icon--not-pressed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-volume2">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
                </svg>
                <svg class="h5ap-svg-icon icon--pressed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-volume-x">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                    <line x1="22" y1="9" x2="16" y2="15"></line>
                    <line x1="16" y1="9" x2="22" y2="15"></line>
                </svg>
                </button>
                <input type="range" data-plyr="volume" min="0" max="1" step="0.01" class="h5ap-w-full h5ap-h-2 h5ap-bg-gray-200 h5ap-rounded-lg h5ap-appearance-none h5ap-cursor-pointer" value="1">
            </div>
          </div>
        </div>
      </div>`
}

export default GlassMorphism;