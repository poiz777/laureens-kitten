/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { useBlockProps, InspectorControls, InnerBlocks } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, ColorPalette } from '@wordpress/components';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * Those files can contain any CSS code that gets applied to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './editor.scss';
import meta from './block.json';
import {BannerComponent} from "./components/BannerComponent/BannerComponent";

/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @return {Element} Element to render.
 */
export default function Edit(props) {
	// const [ color, setColor ] = useState ( '#f00' );
	const {className, ...blockProps} = useBlockProps();
	const colors = [
		{ name: 'red', color: '#f00' },
		{ name: 'white', color: '#fff' },
		{ name: 'blue', color: '#00f' },
	];
	return (
		<>
			<div {...blockProps} className={`${className} alignfull`}>
				<BannerComponent
				                 showInFe={props.attributes.showBanner}
				                 bannerBg={props.attributes.bannerBg} />
				<InnerBlocks />
			</div>
			<InspectorControls>
				<PanelBody title={ __('Settings', meta.textdomain) }>
					<div style={{ display: 'flex'}}>
						<ToggleControl checked={props.attributes.showBanner} onChange={(newVal) => {
							props.setAttributes({
								showBanner: newVal,
							});
						}}/>
						<span>{ __('Show Banner', meta.textdomain) }</span>
					</div>
					<div style={{ display: 'flex'}}>
						<ColorPalette colors={ colors }
						              value={ props.attributes.bannerBg || '#FF0000' }
						              onChange={ ( color ) => {
							              props.setAttributes({bannerBg: color})
						              } } />
						<span>{ __('Banner Background:', meta.textdomain) }</span>
					</div>
				</PanelBody>
			</InspectorControls>
		</>
	);
}
