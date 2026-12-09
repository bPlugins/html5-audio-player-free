import './admin.scss';
import App from './App';
import { dashboardInfo } from './utils/data';

// Reads the JSON printed on the container, renders into it, then removes the attribute
const mount = (id, render) => {
	const el = document.getElementById(id);
	// This script also loads on other plugin pages (e.g. Settings) that have no container to mount into.
	if (!el || !el.dataset.info) {
		return;
	}

	let info = {};
	try {
		info = JSON.parse(el.dataset.info);
	} catch (e) {
		// eslint-disable-next-line no-console
		console.warn('HTML5 Audio Player: Invalid data JSON', e);
	}

	ReactDOM.createRoot(el).render(render(info));

	el.removeAttribute('data-info');
};

document.addEventListener('DOMContentLoaded', () => {
	mount('h5apAdminDashboard', (info) => <App {...dashboardInfo(info)} />);
});
