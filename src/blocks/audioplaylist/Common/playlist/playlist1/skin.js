import { __ } from '@wordpress/i18n';
import thumb from './../../../../../assets/img/sticky-default.jpg';
import { escHTML, escURL } from '../../../../../utils/escape';

const skin = (audios = [], customOptions = {}) => {
    const isPodcast = customOptions?.sourceType === 'podcast';
    const isLoading = customOptions?.isLoading === true;
    const hasMany = audios?.length > 6;


    return `<div class="plyr-wrapper h5ap-w-full h5ap-box-border h5ap-overflow-hidden">
    <div class="h5ap-scrollable-playlist ${hasMany ? 'has-many-items' : ''}" style="${hasMany ? 'min-height: 180px;' : 'min-height: auto;'} overflow-x: hidden; box-sizing: border-box;">
       <div class="h5ap-items h5ap-grid h5ap-grid-cols-3 h5ap-gap-3 h5ap-w-full h5ap-box-border">
       ${audios.length === 0 ? `
           <div class="h5ap-col-span-3 h5ap-text-center h5ap-py-10 h5ap-opacity-60 h5ap-text-xs" style="grid-column: 1 / -1; padding: 40px 0;">
               ${escHTML(isLoading ? __('Loading episodes...', 'html5-audio-player') : __('No episodes found', 'html5-audio-player'))}
           </div>
       ` : audios.map((audio, index) => {
        return `<div class="h5ap-relative h5ap-aspect-square h5ap-rounded-lg h5ap-overflow-hidden h5ap-cursor-pointer h5ap-group" data-plyr="playlist-item" data-index="${index}">
              <img src="${escURL(audio.poster || thumb)}" alt="${escHTML(audio.title)}" class="h5ap-w-full h5ap-h-full h5ap-object-cover">
              <div class="h5ap-absolute h5ap-inset-0 h5ap-bg-black/40 h5ap-flex h5ap-items-center h5ap-justify-center h5ap-opacity-0 h5ap-group-hover:opacity-100 h5ap-transition-opacity">
                 <svg class="icon--not-pressed" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h5ap-lucide h5ap-lucide-play ">
                    <polygon points="5 3 19 12 5 21 5 3"></polygon>
                 </svg>
                 <svg fill="currentColor" width="24px" height="24px" class="icon--pressed" role="presentation"><use xlink:href="#plyr-pause"></use></svg>
              </div>
           </div>`
    }).join('')}
       </div>
    </div>
    <div class="h5ap-text-center h5ap-mt-5 h5ap-mb-4">
       <h2 class="h5ap-text-xl h5ap-font-bold h5ap-mb-1" data-plyr="playlist-title">${escHTML(audios[0]?.title)}</h2>
       <p class="h5ap-opacity-80" data-plyr="playlist-artist">${escHTML(audios[0]?.artist)}</p>
       ${isPodcast && customOptions?.podcastDate !== false && audios[0]?.date ? `<span class="h5ap-podcast-date" style="display:block;font-size:12px;opacity:0.6;margin-top:2px;">${escHTML(audios[0].date)}</span>` : ''}
       ${isPodcast && customOptions?.podcastDesc !== false && audios[0]?.description ? `
           <div class="h5ap-podcast-desc" style="margin-top:6px;margin-bottom:14px;max-width:90%;margin-left:auto;margin-right:auto;">
               <p class="h5ap-podcast-desc-text" style="display:${customOptions?.expandedItems?.[0] ? 'block' : '-webkit-box'};-webkit-line-clamp:${customOptions?.expandedItems?.[0] ? 'none' : 2};-webkit-box-orient:vertical;overflow:hidden;text-overflow:ellipsis;font-size:12px;opacity:0.75;line-height:1.4;margin:0;">
                   ${escHTML(audios[0].description)}
               </p>
               ${audios[0].description.length > 100 ? `
                   <button type="button" class="h5ap-show-more-btn" data-h5ap-expand="0" style="background:none;border:none;color:inherit;padding:0;font-size:11.5px;cursor:pointer;margin-top:6px;margin-bottom:6px;font-weight:600;display:inline-block;outline:none;">
                       ${escHTML(customOptions?.expandedItems?.[0] ? __('Show Less', 'html5-audio-player') : __('Show More', 'html5-audio-player'))}
                   </button>
               ` : ''}
           </div>
       ` : ''}
    </div>
    <div class="h5ap-mb-4 h5ap-mt-5">
       <div class="plyr__progress">
         <input class="h5ap-h-1 h5ap-bg-zinc-800 h5ap-rounded-full h5ap-cursor-pointer" data-plyr="seek" type="range" min="0" max="100" step="0.01" value="0" aria-label="Seek">
         <progress class="plyr__progress__buffer" min="0" max="100" value="0">% buffered</progress>
         <span role="tooltip" class="plyr__tooltip">00:00</span>
     </div>
    <div class="h5ap-flex h5ap-justify-between h5ap-text-sm h5ap-items-center" style="margin-top: 8px; margin-left: 0; margin-right: 0; padding: 0 2px;">
        <span class="plyr__time--current" style="margin: 0 !important; padding: 0 !important;">0:00</span>
        <div class="h5ap-flex h5ap-items-center h5ap-gap-2" style="line-height: 1; margin: 0 !important; padding: 0 !important;">
            <span class="plyr__time--duration" style="margin: 0 !important; padding: 0 !important;">0:00</span>
            ${audios[0]?.source ? `
                <a class="h5ap-p-1 h5ap-text-white h5ap-opacity-80 h5ap-hover:opacity-100 h5ap-flex h5ap-items-center h5ap-justify-center" target="_blank" download href="${escURL(audios[0].source)}" title="${escHTML(__('Download Track', 'html5-audio-player'))}" style="margin: 0 !important; padding: 0 !important; line-height: 1; display: inline-flex;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: block; margin: 0 !important;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                </a>
            ` : ''}
        </div>
    </div>
    </div>
    <div class="h5ap-flex h5ap-items-center h5ap-justify-center h5ap-gap-4 h5ap-flex-wrap">
       <button class="plyr__control h5ap-p-2 h5ap-hover:text-white" data-plyr="prev" title="${escHTML(__('Previous Track', 'html5-audio-player'))}" aria-label="${escHTML(__('Previous Track', 'html5-audio-player'))}">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
             <polygon points="19 20 9 12 19 4 19 20"></polygon>
             <line x1="5" y1="19" x2="5" y2="5" stroke-width="2.5"></line>
          </svg>
       </button>
       <button aria-label="${escHTML(__('Play', 'html5-audio-player'))}" class="plyr__control h5ap-p-4 h5ap-bg-amber-500 h5ap-rounded-full h5ap-hover:bg-amber-400 h5ap-leading-0" data-plyr="play">
          <svg class="icon--pressed" role="presentation"><use xlink:href="#plyr-pause"></use></svg>
          <svg class="icon--not-pressed" role="presentation"><use xlink:href="#plyr-play"></use></svg>
          <span class="label--pressed plyr__tooltip" role="tooltip">Pause</span>
          <span class="label--not-pressed plyr__tooltip" role="tooltip">Play</span>
       </button>
       <button class="plyr__control h5ap-p-2 h5ap-hover:text-white" data-plyr="next" title="${escHTML(__('Next Track', 'html5-audio-player'))}" aria-label="${escHTML(__('Next Track', 'html5-audio-player'))}">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
             <polygon points="5 4 15 12 5 20 5 4"></polygon>
             <line x1="19" y1="5" x2="19" y2="19" stroke-width="2.5"></line>
          </svg>
       </button>
    </div>
 </div>`

}

export default skin;
