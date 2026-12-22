// Small inline icons, kept local so the page never loads anything from another server.
const svg = (children, viewBox = '0 0 24 24') => (
	<svg viewBox={viewBox} width="1em" height="1em" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true" focusable="false">
		{children}
	</svg>
);

export const logo = (
	<svg viewBox="0 0 40 40" width="40" height="40" aria-hidden="true" focusable="false">
		<rect width="40" height="40" rx="9" fill="#04a504" />
		<path d="M7 21h6l3-7 5 13 4-10 2 4h6" fill="none" stroke="#fff" strokeWidth="2.6" strokeLinecap="round" strokeLinejoin="round" />
	</svg>
);

export const play = svg(<path d="M7 4.5v15l12-7.5z" />);
export const clock = svg(<><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></>);
export const shield = svg(<><path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6z" /><path d="m9 12 2 2 4-4" /></>);
export const warning = svg(<><path d="M12 4 2.5 20h19z" /><path d="M12 10v4M12 17.5v.01" /></>);
export const arrow = svg(<path d="M5 12h14m-6-6 6 6-6 6" />);
export const trash = svg(<><path d="M4 7h16M10 11v6M14 11v6" /><path d="M6 7l1 13h10l1-13M9 7V4h6v3" /></>);
export const music = svg(<><path d="M9 18V5l11-2v13" /><circle cx="6" cy="18" r="3" /><circle cx="17" cy="16" r="3" /></>);
export const radio = svg(<><circle cx="12" cy="12" r="2" /><path d="M16.2 7.8a6 6 0 0 1 0 8.4M7.8 16.2a6 6 0 0 1 0-8.4M19 5a10 10 0 0 1 0 14M5 19A10 10 0 0 1 5 5" /></>);
export const star = svg(<path d="M12 3l2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1-5.4 3.1 1.3-6L3.3 9.2l6.1-.6z" />);
