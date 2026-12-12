import { useEffect, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import { dismissBroken } from '../api';
import { warning } from '../icons';

// Lists the audio files that failed to play for several visitors, so the site owner knows which link to fix.
export default function Broken({ count, tracks }) {
	const [items, setItems] = useState(tracks || []);
	const [total, setTotal] = useState(count);
	const [busy, setBusy] = useState(false);

	useEffect(() => {
		setItems(tracks || []);
		setTotal(count);
	}, [count, tracks]);

	// Clears the stored errors of these files (all of them when ids is empty), so a file only returns if it fails again.
	const dismiss = (ids = []) => {
		setBusy(true);
		dismissBroken(ids)
			.then((res) => {
				setItems(res && Array.isArray(res.brokenTracks) ? res.brokenTracks : []);
				setTotal(res && typeof res.broken === 'number' ? res.broken : 0);
			})
			.finally(() => setBusy(false));
	};

	if (!total) {
		return null;
	}

	return (
		<div className="h5ap-an-alert" role="alert">
			<span className="h5ap-an-alert__icon">{warning}</span>
			<div className="h5ap-an-alert__body">
				<span className="h5ap-an-alert__tag">{__('Action needed', 'html5-audio-player')}</span>
				<strong>
					{sprintf(
						/* translators: %d: number of audio files */
						_n('%d audio file failed to play for several visitors in the last 2 days.', '%d audio files failed to play for several visitors in the last 2 days.', total, 'html5-audio-player'),
						total
					)}
				</strong>
				<p>{__('The file may have been moved or deleted. Check these audio links in your players, then mark them as fixed.', 'html5-audio-player')}</p>
				{items.length > 0 && (
					<ul>
						{items.map((track) => (
							<li key={track.id}>
								<span>{track.title}</span>
								<code>{track.source}</code>
								<button type="button" className="h5ap-an-alert__fix" onClick={() => dismiss([track.id])} disabled={busy}>
									{__('Mark as fixed', 'html5-audio-player')}
								</button>
							</li>
						))}
					</ul>
				)}
			</div>
			<button type="button" className="h5ap-an-alert__dismiss" onClick={() => dismiss()} disabled={busy}>
				{__('Dismiss all', 'html5-audio-player')}
			</button>
		</div>
	);
}
