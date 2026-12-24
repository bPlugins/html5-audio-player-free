// Player settings printed by the server next to each player (h5ap_print_player_data() in inc/functions.php).
// Markup with no entry was not rendered by the plugin (for example HTML typed into a post), so it is not started.

const ID_PATTERN = /^[A-Za-z][\w-]{0,63}$/;
const started = new Set();

export const isSafeId = (id) => typeof id === 'string' && ID_PATTERN.test(id);

/**
 * The settings for this element, or null when the server printed none for its id
 * or a player with this id has already started.
 */
export const getPlayerData = (el) => {
    const id = el && el.id;
    if (!isSafeId(id) || started.has(id)) {
        return null;
    }
    const all = window.h5apPlayers;
    const data = all && Object.prototype.hasOwnProperty.call(all, id) ? all[id] : null;
    return data && typeof data === 'object' && !Array.isArray(data) ? data : null;
};

export const markStarted = (el) => started.add(el.id);
