// A number of seconds from saved settings. Anything that is not a positive number (for example text typed
// into the markup) gives the fallback, so it never reaches the player's HTML templates.
const safeSeconds = (value, fallback = 10, max = 3600) => {
    const n = Number(value);
    return Number.isFinite(n) && n > 0 ? Math.min(n, max) : fallback;
};

export default safeSeconds;
