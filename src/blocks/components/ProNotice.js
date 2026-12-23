// A note about what Pro adds. Same look as the bpl-tools Notice, with a neutral info icon instead of a crown.
import '../../../../bpl-tools/Components/Notice/style.scss';

const ProNotice = ({ className = 'mt10', children }) => (
	<div className={`bPlNotice premium ${className}`}>
		<div className='icon'>
			<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' strokeWidth='2' strokeLinecap='round' strokeLinejoin='round' aria-hidden='true'>
				<circle cx='12' cy='12' r='10' /><line x1='12' y1='16' x2='12' y2='12' /><line x1='12' y1='8' x2='12.01' y2='8' />
			</svg>
		</div>
		<span>{children}</span>
	</div>
);

export default ProNotice;
