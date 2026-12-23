import { escHTML } from '../../../../utils/escape';

const Soft = ({ title, sourceType, statusText = 'LIVE' }) => (`
    <div class="h5ap-skin_container h5ap-bg-blue-50 h5ap-rounded-xl h5ap-p-4 h5ap-border h5ap-border-blue-100">
        <div class="h5ap-flex h5ap-items-center h5ap-space-x-2 h5ap-mb-3">
            ${sourceType === 'stream' ? `<div class="h5ap-w-2 h5ap-h-2 h5ap-bg-red-500 h5ap-rounded-full h5ap-animate-pulse"></div>
            <span class="h5ap-status-text h5ap-rounded h5ap-px-2 h5ap-text-xs h5ap-font-medium h5ap-text-blue-700">${escHTML(statusText)}</span>` : ''}
            <span class="h5ap-title h5ap-text-xs h5ap-text-blue-500">${escHTML(title)}</span>
        </div>
        <div class="h5ap-mb-3">
            <div class="h5ap-overflow-hidden">
                <p class="h5ap-text-sm h5ap-text-blue-800 h5ap-animate-pulse" data-plyr="current-track"></p>
            </div>
        </div>
        <div class="h5ap-flex h5ap-items-center h5ap-justify-between">
            <button aria-label="Play" class="h5ap-w-12 h5ap-h-12 h5ap-p-0 plyr___control h5ap-play-icon h5ap-rounded-full h5ap-bg-white h5ap-border-none h5ap-text-gray-800 h5ap-flex h5ap-items-center h5ap-justify-center h5ap-transition-colors h5ap-duration-200 h5ap-flex-shrink-0" data-plyr="play">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-play icon--not-pressed">
                    <polygon points="5 3 19 12 5 21 5 3"></polygon>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-pause icon--pressed"><rect width="4" height="16" x="6" y="4"></rect><rect width="4" height="16" x="14" y="4"></rect></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-loader-2 icon--loading h5ap-animate-spin">
                    <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                </svg>
            </button>
            <div class="h5ap-flex h5ap-items-center h5ap-space-x-2">
                <button class="h5ap-svg-icon h5ap-cursor-pointer h5ap-text-gray-500 h5ap-hover:bg-transparent h5ap-border-none plyr___control" aria-label="Mute" data-plyr="mute">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-volume2 icon--not-pressed">
                        <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                        <path d="M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                        <path d="M19.07 4.93a10 10 0 0 1 0 14.14"></path>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-volume-x icon--pressed">
                        <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                        <line x1="22" y1="9" x2="16" y2="15"></line>
                        <line x1="16" y1="9" x2="22" y2="15"></line>
                    </svg>
                </button>
                <input type="range" data-plyr="volume" min="0" max="1" step="0.01" class="h5ap-w-full h5ap-h-2 h5ap-bg-gray-200 h5ap-rounded-lg h5ap-appearance-none h5ap-cursor-pointer" value="1" />
            </div>
        </div>
    </div>
`);

export default Soft;