import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	CheckboxControl,
} from '@wordpress/components';

const DEFAULT_LEVELS = [ 2, 3 ];
const ALL_LEVELS = [ 1, 2, 3, 4, 5, 6 ];

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: 'qs-card',
	} );
	const heading = attributes.heading || 'On this page';
	const selectedLevels = Array.isArray( attributes.levels )
		? attributes.levels
		: DEFAULT_LEVELS;

	const toggleLevel = ( level, checked ) => {
		let nextLevels = checked
			? [ ...selectedLevels, level ]
			: selectedLevels.filter( ( item ) => item !== level );

		nextLevels = [ ...new Set( nextLevels ) ].sort( ( a, b ) => a - b );

		if ( ! nextLevels.length ) {
			nextLevels = DEFAULT_LEVELS;
		}

		setAttributes( { levels: nextLevels } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title="Table of Contents" initialOpen={ true }>
					<TextControl
						label="Heading"
						value={ heading }
						onChange={ ( value ) => setAttributes( { heading: value } ) }
					/>
					{ ALL_LEVELS.map( ( level ) => (
						<CheckboxControl
							key={ level }
							label={ `Generate links for H${ level }` }
							checked={ selectedLevels.includes( level ) }
							onChange={ ( checked ) => toggleLevel( level, checked ) }
						/>
					) ) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<h2 className="text-lg font-semibold text-navy">{ heading }</h2>
				<p className="qs-small mt-2">
					Links are generated from the selected heading levels in this post.
				</p>
				<p className="qs-small mt-1 text-text-muted">
					Current levels: { selectedLevels.map( ( level ) => `H${ level }` ).join( ', ' ) }
				</p>
			</div>
		</>
	);
}
