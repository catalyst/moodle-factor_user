<?php
// This file is part of Moodle - http://moodle.org/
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

/**
 * Language strings.
 *
 * @package     factor_user
 * @author      Brendan Heywood <brendan@catalyst-au.net>
 * @copyright   Catalyst IT
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['pluginname'] = 'Exempted users';
$string['privacy:metadata'] = 'The Exempted users factor plugin does not store any personal data.';
$string['settings:description'] = '<p>Specify individual user accounts that are exempted from MFA requirements. Users listed here will automatically pass this factor, bypassing the need for additional authentication.</p>
<p>This is intended for integration accounts or service accounts that cannot complete interactive MFA.</p>';
$string['settings:shortdescription'] = 'Specify individual users who are exempt from MFA. Intended for integration or service accounts.';
$string['settings:usernames'] = 'Exempted usernames';
$string['settings:usernames_help'] = 'Enter the usernames of users who should be exempt from MFA, one per line. These users will automatically pass this factor.';
$string['summarycondition'] = 'is one of the following exempted users: {$a}';
