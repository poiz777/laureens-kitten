/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import {BannerComponent} from "./components/BannerComponent/BannerComponent";

/**
 * The save function defines the way in which the different attributes should
 * be combined into the final markup, which is then serialized by the block
 * editor into `post_content`.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#save
 *
 * @return {Element} Element to render.
 */
export default function save(props) {
	const blockProps = useBlockProps.save();
	const {children} = useInnerBlocksProps.save(blockProps);

	return children ?? null;
}

/*return (
	<>
		{children}
	<p {...blockProps}>HELLLLLLLLOOOOO</p>
	</>
)*/
