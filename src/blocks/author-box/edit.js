import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const {
		writtenByText = 'Written by',
		showWrittenBy = true,
		showRole = true,
		showAvatar = true,
		showLinkedIn = true,
		showX = true,
		showFacebook = true,
		layout = 'sidebar',
	} = attributes;
	const isMainLayout = layout === 'main';
	const blockProps = useBlockProps( {
		className: `qs-author-box${ isMainLayout ? ' qs-author-box-main' : '' }`,
	} );
	const authorDetails = (
		<>
			<div className="qs-author-box__bio">
				<p>
					Author details are pulled from the selected post author's WordPress
					profile.
				</p>
				<p>
					Use the user profile screen to edit the bio, role and social profile
					URLs.
				</p>
			</div>

			<div className="qs-author-box__socials" aria-label="Author social profiles">
				{ showLinkedIn && <span className="qs-author-box__social">in</span> }
				{ showX && <span className="qs-author-box__social">X</span> }
				{ showFacebook && <span className="qs-author-box__social">f</span> }
			</div>
		</>
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title="Author Box" initialOpen={ true }>
					<SelectControl
						label="Layout"
						value={ layout }
						options={ [
							{ label: 'Sidebar', value: 'sidebar' },
							{ label: 'Main content', value: 'main' },
						] }
						onChange={ ( value ) => setAttributes( { layout: value } ) }
					/>
					<TextControl
						label="Written by text"
						value={ writtenByText }
						onChange={ ( value ) =>
							setAttributes( { writtenByText: value } )
						}
					/>
					<ToggleControl
						label="Show written by text"
						checked={ showWrittenBy }
						onChange={ ( value ) =>
							setAttributes( { showWrittenBy: value } )
						}
					/>
					<ToggleControl
						label="Show profile photo"
						checked={ showAvatar }
						onChange={ ( value ) => setAttributes( { showAvatar: value } ) }
					/>
					<ToggleControl
						label="Show author role"
						checked={ showRole }
						onChange={ ( value ) => setAttributes( { showRole: value } ) }
					/>
				</PanelBody>

				<PanelBody title="Social Links" initialOpen={ false }>
					<ToggleControl
						label="Show LinkedIn"
						checked={ showLinkedIn }
						onChange={ ( value ) =>
							setAttributes( { showLinkedIn: value } )
						}
					/>
					<ToggleControl
						label="Show X"
						checked={ showX }
						onChange={ ( value ) => setAttributes( { showX: value } ) }
					/>
					<ToggleControl
						label="Show Facebook"
						checked={ showFacebook }
						onChange={ ( value ) =>
							setAttributes( { showFacebook: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps } aria-label="Author box preview">
				<div className="qs-author-box__header">
					{ showAvatar && (
						<div className="qs-author-box__avatar" aria-hidden="true">
							MB
						</div>
					) }
					<div className="qs-author-box__identity">
						{ showWrittenBy && writtenByText && (
							<p className="qs-author-box__eyebrow">{ writtenByText }</p>
						) }
						<h2 className="qs-author-box__name">Marcos Barreto</h2>
						{ showRole && (
							<p className="qs-author-box__role">
								Founder · WordPress Specialist
							</p>
						) }
						{ isMainLayout && authorDetails }
					</div>
				</div>

				{ ! isMainLayout && authorDetails }
			</div>
		</>
	);
}
