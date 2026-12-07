<?php
/**
 * Title: Article lead
 * Slug: marigold-press/article-lead
 * Categories: text, featured
 * Keywords: intro, lead
 * Description: A short kicker and a paragraph for the opening of an article.
 */
?>
<!-- wp:paragraph {"fontFamily":"system-sans","style":{"typography":{"fontSize":"0.75rem","letterSpacing":"0.14em","textTransform":"uppercase"}}} -->
<p class="has-system-sans-font-family" style="font-size:0.75rem;letter-spacing:0.14em;text-transform:uppercase"><?php echo esc_html__( 'Field note', 'marigold-press' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Start the piece with the fact a reader needs first, then let the rest of the column carry the detail.', 'marigold-press' ); ?></p>
<!-- /wp:paragraph -->
