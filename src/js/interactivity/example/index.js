import { store, getContext } from '@wordpress/interactivity';

store( 'block-starter/example', {
	actions: {
		toggle() {
			const context = getContext();
			context.isOpen = ! context.isOpen;
		},
	},
} );
