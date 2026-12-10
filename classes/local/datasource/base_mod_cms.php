<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace mod_cms\local\datasource;

use mod_cms\local\lib;
use mod_cms\local\model\cms;
use mod_cms\local\model\cms_types;

/**
 * Base class for mod_cms defined data sources.
 *
 * @package   mod_cms
 * @author    Jason den Dulk <jasondendulk@catalyst-au.net>
 * @copyright 2023, Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class base_mod_cms extends base {
    /**
     * Get the cache used by the datasource.
     *
     * @return \cache
     */
    public function get_cache(): \cache {
        return \cache::make('mod_cms', 'cms_content_' . self::get_shortname());
    }

    /**
     * Whether the CMS type gives checkboxes to templates as true/false, rather than as the text 'Yes' or 'No'.
     *
     * @return bool
     */
    protected function checkboxes_as_bool(): bool {
        return (int) $this->cms->get_type()->get('checkboxformat') === cms_types::CHECKBOX_BOOL;
    }

    /**
     * Get the value of a custom field for use in a template.
     *
     * Checkboxes can be given as booleans so that templates can use them as sections, eg {{#flag}}...{{/flag}} and
     * {{^flag}}...{{/flag}}. Their display value ('Yes' or 'No') is never empty, so it always counts as true.
     *
     * @param \core_customfield\data_controller $data
     * @param bool $checkboxasbool Give checkboxes as true/false. See checkboxes_as_bool().
     * @return mixed
     */
    protected function export_field_value(\core_customfield\data_controller $data, bool $checkboxasbool) {
        if ($checkboxasbool && $data->get_field()->get('type') === 'checkbox') {
            return (bool) $data->get_value();
        }
        return $data->export_value();
    }

    /**
     * Returns the cache key fragment for the config, including how checkboxes are given, as that changes the data.
     *
     * For datasources that use export_field_value().
     *
     * @return string|null
     */
    protected function get_config_cache_key_with_checkbox_format(): ?string {
        $key = parent::get_config_cache_key();
        if (is_null($key)) {
            return null;
        }
        // Cache keys can only have letters, digits and underscores.
        return $key . ($this->checkboxes_as_bool() ? '_checkboxbool' : '');
    }
}
