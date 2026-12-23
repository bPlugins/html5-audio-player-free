import { __ } from '@wordpress/i18n';
import { Outlet, Link, useLocation } from 'react-router-dom';

import Header from './Header';

// A function, so the names are translated after the translations are loaded.
const getNavigation = () => [
	{ name: __('Welcome', 'html5-audio-player'), href: '/welcome' },
	{ name: __('Demos', 'html5-audio-player'), href: '/demos' },
	{ name: __('Pricing', 'html5-audio-player'), href: '/pricing' },
	{ name: __('Feature Comparison', 'html5-audio-player'), href: '/feature-comparison' },
	{ name: __('Settings', 'html5-audio-player'), href: '/settings' }
];

const Layout = (props) => {
	const location = useLocation();

	return <div className='bPlDashboard'>
		<Header {...props}>
			<nav className='bPlDashboardNav'>
				{getNavigation()
					?.map((item, index) => <Link
						key={index}
						to={item.href}
						className={`navLink ${location.pathname === item.href ? 'active' : ''}`}
					>
						{item.name}
					</Link>)}
			</nav>
		</Header>

		<main className='bPlDashboardMain'>
			<Outlet />
		</main>
	</div>
}
export default Layout;