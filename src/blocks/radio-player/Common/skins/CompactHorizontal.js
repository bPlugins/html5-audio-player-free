import { escHTML } from '../../../../utils/escape';

const CompactHorizontal = ({ title, sourceType, statusText }) => {

    return `
        <div class="h5ap-skin_container h5ap-bg-gray-800 h5ap-rounded-full h5ap-px-6 h5ap-py-3 h5ap-flex h5ap-items-center h5ap-space-x-4 h5ap-shadow-lg">
            ${sourceType === 'stream' ? `<div class="h5ap-flex h5ap-items-center h5ap-space-x-2">
                <div class="h5ap-w-2 h5ap-h-2 h5ap-bg-red-500 h5ap-rounded-full h5ap-animate-pulse"></div><span class="h5ap-status-text h5ap-rounded h5ap-px-2 h5ap-text-xs h5ap-font-medium h5ap-text-red-400">${escHTML(statusText)}</span>
            </div>` : ''}
            <div class="h5ap-flex-1 h5ap-min-w-0">
                <div class="h5ap-overflow-hidden">
                    <p class="h5ap-title h5ap-text-sm h5ap-text-white h5ap-animate-pulse h5ap-truncate">${escHTML(title)}</p>
                </div>
            </div>
            <button aria-label="Play" class="h5ap-w-12 h5ap-h-12 h5ap-p-0 plyr___control h5ap-play-icon h5ap-border-none h5ap-rounded-full h5ap-bg-white h5ap-text-gray-800 h5ap-flex h5ap-items-center h5ap-justify-center h5ap-hover:bg-gray-100 h5ap-transition-colors h5ap-duration-200 h5ap-flex-shrink-0" data-plyr="play">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-play icon--not-pressed">
                    <polygon points="5 3 19 12 5 21 5 3"></polygon>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-pause icon--pressed"><rect width="4" height="16" x="6" y="4"></rect><rect width="4" height="16" x="14" y="4"></rect></svg>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-loader-2 icon--loading h5ap-animate-spin">
                    <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                </svg>
            </button>
        </div>
    `
}

export default CompactHorizontal;