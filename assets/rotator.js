( () => {
	const cfg = window.siteinfoRotator;
	const els = document.querySelectorAll( '.siteinfo-rotator' );
	if ( ! cfg || ! els.length || cfg.taglines.length < 2 ) return;

	// Fisher-Yates shuffle, done in the browser so page-cached HTML is still random per visit.
	const list = [ ...cfg.taglines ];
	for ( let n = list.length - 1; n > 0; n-- ) {
		const j = Math.floor( Math.random() * ( n + 1 ) );
		[ list[ n ], list[ j ] ] = [ list[ j ], list[ n ] ];
	}

	const fade = matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 0 : cfg.fade;
	let i = 0;
	let timer;

	const show = ( animate ) => {
		els.forEach( ( el ) => {
			el.textContent = list[ i ];
			if ( animate && fade ) el.animate( [ { opacity: 0 }, { opacity: 1 } ], { duration: fade } );
		} );
	};

	const schedule = () => {
		clearTimeout( timer );
		timer = setTimeout( next, cfg.delay * 1000 );
	};

	const next = () => {
		i = ( i + 1 ) % list.length;
		show( true );
		schedule();
	};

	// Replace the (possibly cached) server-rendered tagline right away, without a fade.
	show( false );

	if ( ! cfg.rotate ) return; // Random pick on load only.

	// Pause while the tab is hidden.
	document.addEventListener( 'visibilitychange', () => ( document.hidden ? clearTimeout( timer ) : schedule() ) );
	schedule();
} )();
