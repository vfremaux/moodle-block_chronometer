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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Global settings of the block_chronometer plugin.
 *
 * @package block_chronometer
 * @copyright  2006 Valery Fremaux (valery.fremaux@gmail.com)
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

defined('MOODLE_INTERNAL') || die();

$sizeoptions = [
    'little' => get_string('little', 'block_chronometer'),
    'medium' => get_string('medium', 'block_chronometer'),
    'big' => get_string('big', 'block_chronometer'),
];

$settings->add(new admin_setting_configselect(
    'block_chronometer/fontsize',
    get_string('fontsize', 'block_chronometer'),
    get_string('configfontsize', 'block_chronometer'),
    'medium',
    $sizeoptions
));
