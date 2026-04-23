<?php
// This file is part of Moodle - http://moodle.org/

/**
 * SkillUp theme settings.
 *
 * @package    theme_skillup
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings = new admin_settingpage('themesettingskillup', get_string('configtitle', 'theme_skillup'));

    $setting = new admin_setting_configstoredfile(
        'theme_skillup/logo',
        get_string('logo', 'theme_skillup'),
        get_string('logo_desc', 'theme_skillup'),
        'logo',
        0,
        ['accepted_types' => ['.svg', '.png', '.jpg', '.jpeg', '.webp']]
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_configstoredfile(
        'theme_skillup/logocompact',
        get_string('logocompact', 'theme_skillup'),
        get_string('logocompact_desc', 'theme_skillup'),
        'logocompact',
        0,
        ['accepted_types' => ['.svg', '.png', '.jpg', '.jpeg', '.webp']]
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_configcolourpicker(
        'theme_skillup/brandcolor',
        get_string('brandcolor', 'theme_skillup'),
        get_string('brandcolor_desc', 'theme_skillup'),
        '#1B630B'
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_configcolourpicker('theme_skillup/primarycolor', get_string('primarycolor', 'theme_skillup'), '', '#1B630B');
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_configcolourpicker('theme_skillup/secondarycolor', get_string('secondarycolor', 'theme_skillup'), '', '#270B63');
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_configcolourpicker('theme_skillup/accentcolor', get_string('accentcolor', 'theme_skillup'), '', '#630B47');
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_configcolourpicker('theme_skillup/surfacecolor', get_string('surfacecolor', 'theme_skillup'), '', '#ECFCE8');
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_scsscode(
        'theme_skillup/scss',
        get_string('rawscss', 'theme_skillup'),
        get_string('rawscss_desc', 'theme_skillup'),
        '',
        PARAM_RAW
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);
}
