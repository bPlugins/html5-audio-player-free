
import { createRoot } from '@wordpress/element';
import { registerProxySigs } from '../../utils/gDriveProxy';
import { getPlayerData, markStarted } from '../../utils/playerData';

import './../tailwind.scss'
import Playlist from './Common/Playlist';

function initAudioPlaylist() {

    const blocks = document.querySelectorAll('.wp-block-h5ap-audioplaylist[id]');

    blocks.forEach((block) => {
        // Elementor runs this again for every element on the page: start each player only once,
        // or a lazy player gets one more observer (and one more player) each time.
        if (block.dataset.h5apStarted) {
            return;
        }
        const attributers = getPlayerData(block);
        if (!attributers) {
            return;
        }
        block.dataset.h5apStarted = '1';
        markStarted(block);

        registerProxySigs(attributers.proxySigs);
        const id = block.id;
        const renderPlayer = () => {
            createRoot(block).render(<Playlist attributes={attributers} id={id} />);
        };

        const isLazyLoad = attributers.lazyLoad !== undefined ? attributers.lazyLoad : (window.h5apPlayer?.lazyLoad === true);

        if (isLazyLoad && typeof IntersectionObserver !== 'undefined') {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        renderPlayer();
                        observer.unobserve(block);
                    }
                });
            }, { rootMargin: '200px' });
            observer.observe(block);
        } else {
            renderPlayer();
        }

    })
}

document.addEventListener('DOMContentLoaded', initAudioPlaylist);
document.addEventListener('h5ap_init', initAudioPlaylist);

if (typeof window.h5apInit === 'undefined') {
    window.h5apInit = function () {
        document.dispatchEvent(new Event('h5ap_init'));
    };
}

// Elementor adds widgets (for example a Shortcode widget with [player]) after the page has loaded,
// so start any player it adds.
if (window.jQuery) {
    const onElementorReady = () => window.elementorFrontend?.hooks?.addAction('frontend/element_ready/global', initAudioPlaylist);
    if (window.elementorFrontend?.hooks) {
        onElementorReady();
    } else {
        window.jQuery(window).on('elementor/frontend/init', onElementorReady);
    }
}
