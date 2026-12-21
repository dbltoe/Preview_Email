<?php
/**
 * Preview Email -- plugin manifest.
 *
 * Links shown in the Plugin Manager, alongside Install / Uninstall / Disable.
 *
 * Zen Cart stores `pluginDescription` in `plugin_control.description` (a TEXT
 * column) and echoes it into the Plugin Manager's info box as raw HTML,
 * without escaping, on every release from v1.5.8 to v3.0.0. Markup placed
 * here appears exactly once, next to the action buttons, with no core file
 * changed.
 *
 * ReadMe opens README.md through the plugin's own admin page
 * (index.php?cmd=preview_email_readme): behind the admin login, superusers
 * only, in its own window. It is shown only to superusers; the page enforces
 * that too, because Zen Cart 1.5.8-2.1 keep the description they first saw.
 * GitHub and Forum Support Thread go off-site, so they open in a new window
 * with rel="noopener noreferrer" (zencart/zencart#8031).
 *
 * On v1.5.8, v2.0 and v2.1 the description is written only by the INSERT that
 * first creates the plugin_control row and never refreshed, so nothing else
 * state-dependent belongs here, and the forum URL must be set
 * BEFORE THE FIRST RELEASE: a URL added later reaches nobody on those
 * releases short of an uninstall and re-install.
 *
 * @package  PreviewEmail
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

$previewEmailReadmeUrl = 'index.php?cmd=preview_email_readme';
// Zen Cart 3.0.0 reads every manifest on every admin page, early (template resolver),
// before admin access is set up: zen_is_superuser() there is a fatal "Undefined constant
// SUPERUSER_PROFILE" that takes down the whole admin. Ask only once that exists.
$previewEmailShowReadme = true;
if (function_exists('zen_is_superuser') && defined('SUPERUSER_PROFILE')) {
    $previewEmailShowReadme = zen_is_superuser();
}
$previewEmailGithubUrl = 'https://github.com/dbltoe/Preview_Email';

/**
 * The Zen Cart forum's support thread for this plugin: the existing Preview
 * Email thread, as the permalink to its opening post.
 */
$previewEmailForumUrl = 'https://www.zen-cart.com/threads/201011?page=1#post-1286460';

$previewEmailButtonGap = '6px';

$previewEmailLinks =
    '<div style="margin:10px 0 0;padding:0 0 0 ' . $previewEmailButtonGap . '">'
    . ($previewEmailShowReadme
        ? '<a href="' . $previewEmailReadmeUrl . '" target="_blank" rel="noopener noreferrer"'
          . ' class="btn btn-primary" role="button"'
          . ' style="margin:0 ' . $previewEmailButtonGap . ' 0 0">ReadMe</a>'
        : '')
    . '<a href="' . $previewEmailGithubUrl . '" target="_blank" rel="noopener noreferrer"'
    . ' class="btn btn-primary" role="button"'
    . ' style="margin:0 ' . $previewEmailButtonGap . ' 0 0">GitHub</a>'
    . ($previewEmailForumUrl !== ''
        ? '<a href="' . $previewEmailForumUrl . '" target="_blank" rel="noopener noreferrer"'
          . ' class="btn btn-primary" role="button"'
          . ' style="margin:0 ' . $previewEmailButtonGap . ' 0 0">Forum Support Thread</a>'
        : '')
    . '</div>';

return [
    'pluginVersion' => 'v3.0.6',
    'pluginName' => 'Preview Email',
    'pluginDescription' =>
        'See every email your store can send, built from your own recent customers, orders and '
        . 'products, as HTML or as the plain-text part, and send yourself a test in either format. '
        . 'Covers all of Zen Cart\'s own emails, finds the emails your add-ons send, and lists any '
        . 'template file nothing claims. Tools &gt; Preview Email.'
        . $previewEmailLinks,
    // Shown as the Author in Plugin Manager, and stored in
    // plugin_control.author / plugin_control_versions.author (varchar(64)).
    'pluginAuthor' => 'myZenCartZone.com (dbltoe)',
    // ID of the Plugins Library listing this continues, Preview Email by
    // swguy: https://www.zen-cart.com/plugins/preview-email-vb2220. It has
    // to be right the FIRST time a store installs the plugin: on v1.5.8/
    // v2.0/v2.1 the row keeps whatever the original INSERT put there.
    'pluginId' => 2220,
    'zcVersions' => ['v1.5.8', 'v2.0.0', 'v2.0.1', 'v2.0.2', 'v2.1.0', 'v2.1.1', 'v2.2.0', 'v2.2.1', 'v2.2.2', 'v2.2.3', 'v2.3.0', 'v3.0.0'],
    'changelog' => 'changelog.txt',
    'github_repo' => $previewEmailGithubUrl,
    'pluginGroups' => [],
];
