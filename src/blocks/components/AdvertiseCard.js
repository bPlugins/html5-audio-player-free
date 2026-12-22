import { __ } from '@wordpress/i18n';

import Button from '../../../../bpl-tools/Components/Button/Button';
import '../../../../bpl-tools/ProControls/AdvertiseCard/style.scss';

// The shared Pro card of the block settings (bpl-tools ProControls/AdvertiseCard) for the free plugin only: no
// premium branch, and plain wording about what Pro adds.
const AdvertiseCard = ({ planLink }) => <div className='bPlAdvertiseCard getPro'>
	<h4>{__('HTML5 Audio Player Pro', 'html5-audio-player')}</h4>
	<p>{__('Get more skins, playlist layouts and player options with Pro.', 'html5-audio-player')}</p>

	<Button variant='primary' href={planLink} target='_blank' rel='noopener noreferrer'>
		{__('See what Pro adds', 'html5-audio-player')}
	</Button>
</div>;
export default AdvertiseCard;
