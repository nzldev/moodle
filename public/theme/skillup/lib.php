<?php
// This file is part of Moodle - http://moodle.org/

/**
 * SkillUp theme library.
 *
 * @package    theme_skillup
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Returns the main SCSS content for SkillUp.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_skillup_get_main_scss_content($theme): string {
    global $CFG;

    $presetpath = $CFG->dirroot . '/theme/skillup/scss/preset/default.scss';
    $scss = file_get_contents($presetpath);
    $scss .= "\n" . file_get_contents($CFG->dirroot . '/theme/skillup/scss/skillup.scss');

    return $scss;
}

/**
 * Pre SCSS from settings.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_skillup_get_pre_scss($theme): string {
    $scss = '';

    $vars = [
        'primarycolor' => 'skillup-primary',
        'secondarycolor' => 'skillup-secondary',
        'accentcolor' => 'skillup-accent',
        'surfacecolor' => 'skillup-surface-soft',
        'brandcolor' => 'primary',
    ];

    foreach ($vars as $key => $varname) {
        $value = $theme->settings->{$key} ?? null;
        if (!empty($value)) {
            $scss .= '$' . $varname . ': ' . $value . ";\n";
        }
    }

    return $scss;
}

/**
 * Extra SCSS from settings.
 *
 * @param theme_config $theme
 * @return string
 */
function theme_skillup_get_extra_scss($theme): string {
    $content = '';

    $logo = $theme->setting_file_url('logo', 'logo');
    if (!empty($logo)) {
        $content .= ".navbar.fixed-top .navbar-brand::before { background-image: url('{$logo}'); }\n";
    }

    if (!empty($theme->settings->scss)) {
        $content .= "\n" . $theme->settings->scss;
    }

    return $content;
}

/**
 * Plugin file serving.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function theme_skillup_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []): bool {
    if ($context->contextlevel !== CONTEXT_SYSTEM) {
        send_file_not_found();
    }

    $allowed = ['logo', 'logocompact'];
    if (!in_array($filearea, $allowed, true)) {
        send_file_not_found();
    }

    $theme = theme_config::load('skillup');
    if (!array_key_exists('cacheability', $options)) {
        $options['cacheability'] = 'public';
    }

    return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);
}
