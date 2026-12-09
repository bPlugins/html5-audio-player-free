import { useState } from 'react';
import { __ } from '@wordpress/i18n';

/**
 * The Pricing, Feature Comparison and Deal pages load the current plans and prices from api.bplugins.com as soon as
 * they open. So that nothing is sent without the admin's say-so, they are shown only after this button is clicked.
 */
const LoadOnClick = ({ children }) => {
	const [accepted, setAccepted] = useState(false);

	if (accepted) {
		return children;
	}

	return <div style={{ maxWidth: 560, margin: '48px auto', padding: 24, textAlign: 'center', background: '#fff', border: '1px solid #dcdcde', borderRadius: 8 }}>
		<h2 style={{ marginTop: 0 }}>{__('Pro plans and prices', 'html5-audio-player')}</h2>
		<p>{__('The current plans and prices are loaded from api.bplugins.com when you click the button. Only this plugin\'s product ID is sent, no data about you or your site.', 'html5-audio-player')}</p>
		<button type="button" className="button button-primary button-hero" onClick={() => setAccepted(true)}>
			{__('Show plans and prices', 'html5-audio-player')}
		</button>
	</div>;
};

export default LoadOnClick;
