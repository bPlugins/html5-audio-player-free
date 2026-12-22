import { __ } from '@wordpress/i18n';

import HeaderBase from '../../../bpl-tools/Admin/Header/Base';
import Button from '../../../bpl-tools/Components/Button/Button';

// The shared free header (bpl-tools Admin/Header/Free) without its padlock icon: the "Upgrade Pro" button only opens
// the Pricing tab, and no feature of the free plugin is locked.
const Header = (props) => <HeaderBase {...props} buttons={<>
	{props.displayOurPlugins && <a className='linkButton' href='#our-plugins'>{__('Our Plugins', 'html5-audio-player')}</a>}

	<Button className='upgrade' href='#pricing'>
		{__('Upgrade Pro', 'html5-audio-player')}
	</Button>
</>} />;
export default Header;
