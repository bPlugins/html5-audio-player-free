/**
 * Starts a player that has Autoplay on, and follows the Mute setting (it never mutes the player by itself).
 * Browsers often block sound that starts without a click. When that happens the player starts on the visitor's
 * first click, tap or key press instead, so the audio is not muted and nothing is lost.
 */
export function startAutoplay(player) {
    if (!player || typeof player.play !== 'function') {
        return;
    }

    const events = ['pointerdown', 'keydown', 'touchend'];
    let waiting = false;

    const cleanup = () => {
        waiting = false;
        events.forEach((name) => document.removeEventListener(name, onInteract, true));
    };

    const onInteract = () => {
        cleanup();
        try {
            const result = player.play();
            if (result && result.catch) {
                result.catch(() => { });
            }
        } catch (e) {
            // the player may have been destroyed in the meantime
        }
    };

    const waitForInteraction = () => {
        if (waiting) {
            return;
        }
        waiting = true;
        events.forEach((name) => document.addEventListener(name, onInteract, { capture: true, once: true }));
    };

    try {
        const result = player.play();
        if (result && result.catch) {
            result.catch(waitForInteraction);
        }
    } catch (e) {
        waitForInteraction();
    }

    // Plyr may be destroyed (for example in the block editor); stop waiting then.
    if (typeof player.once === 'function') {
        player.once('destroyed', cleanup);
    }
}
