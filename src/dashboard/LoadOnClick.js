import { useState } from 'react';
import { __ } from '@wordpress/i18n';

/**
 * The Pricing, Feature Comparison and Deal pages load the current plans and prices from api.bplugins.com as soon as
 * they open. So that nothing is sent without the admin's say-so, they are shown only after this button is clicked.
 * The link next to it opens the plans on bplugins.com instead, which sends nothing from this site.
 */
const PLANS_URL = 'https://bplugins.com/products/html5-audio-player/pricing/';

const LoadOnClick = ({ children }) => {
	const [accepted, setAccepted] = useState(false);

	if (accepted) {
		return children;
	}

	return <section className="h5apPricingGate">
		<span className="h5apPricingGate__eyebrow">{__('Pro plans', 'html5-audio-player')}</span>
		<h2 className="h5apPricingGate__title">{__('See the current plans and prices', 'html5-audio-player')}</h2>
		<p className="h5apPricingGate__text">
			{__('Plans and prices change from time to time, so they are loaded live from api.bplugins.com. This happens only when you ask for it.', 'html5-audio-player')}
		</p>
		<ul className="h5apPricingGate__list">
			<li>{__('Nothing is requested until you click the button.', 'html5-audio-player')}</li>
			<li>{__('Only this plugin\'s product ID is sent.', 'html5-audio-player')}</li>
			<li>{__('No data about you, your site or your visitors is sent.', 'html5-audio-player')}</li>
		</ul>
		<div className="h5apPricingGate__actions">
			<button type="button" className="h5apPricingGate__button" onClick={() => setAccepted(true)}>
				{__('Show plans and prices', 'html5-audio-player')}
			</button>
			<a className="h5apPricingGate__link" href={PLANS_URL} target="_blank" rel="noopener noreferrer">
				{__('View plans on bplugins.com', 'html5-audio-player')} &#8599;
			</a>
		</div>
	</section>;
};

export default LoadOnClick;
