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

namespace factor_user;

use stdClass;
use tool_mfa\local\factor\object_factor_base;

/**
 * User exemption factor class.
 *
 * This factor allows specific users (e.g. integration or service accounts) to
 * pass MFA automatically. Users listed in the configuration will receive a
 * STATE_PASS result, exempting them from needing additional authentication
 * factors. All other users receive STATE_NEUTRAL, meaning this factor does
 * not apply to them and other factors will determine their MFA requirement.
 *
 * @package     factor_user
 * @author      Brendan Heywood <brendan@catalyst-au.net>
 * @copyright   Catalyst IT
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class factor extends object_factor_base {

    /**
     * User factor implementation.
     * This factor is a singleton, return single instance.
     *
     * @param stdClass $user the user to check against.
     * @return array
     */
    public function get_all_user_factors(stdClass $user): array {
        global $DB;
        $records = $DB->get_records('tool_mfa', ['userid' => $user->id, 'factor' => $this->name]);
        if (!empty($records)) {
            return $records;
        }

        // No record yet — create one.
        $record = [
            'userid'        => $user->id,
            'factor'        => $this->name,
            'timecreated'   => time(),
            'createdfromip' => $user->lastip,
            'timemodified'  => time(),
            'revoked'       => 0,
        ];
        $record['id'] = $DB->insert_record('tool_mfa', $record, true);
        return [(object) $record];
    }

    /**
     * User factor implementation.
     * Factor has no interactive input.
     *
     * {@inheritDoc}
     */
    public function has_input(): bool {
        return false;
    }

    /**
     * User factor implementation.
     * Returns STATE_PASS if the current user is in the exemption list,
     * otherwise STATE_NEUTRAL so other factors can determine MFA requirement.
     *
     * {@inheritDoc}
     */
    public function get_state(): string {
        global $USER;

        $exempted = $this->get_exempted_usernames();
        if (empty($exempted)) {
            return \tool_mfa\plugininfo\factor::STATE_NEUTRAL;
        }

        if (in_array($USER->username, $exempted)) {
            return \tool_mfa\plugininfo\factor::STATE_PASS;
        }

        return \tool_mfa\plugininfo\factor::STATE_NEUTRAL;
    }

    /**
     * User factor implementation.
     * Cannot set state, return true.
     *
     * @param string $state the state constant to set
     * @return bool
     */
    public function set_state(string $state): bool {
        return true;
    }

    /**
     * User factor implementation.
     * User cannot influence this factor — result is always the current state.
     *
     * @param stdClass $user
     * @return array
     */
    public function possible_states(stdClass $user): array {
        return [$this->get_state()];
    }

    /**
     * User factor implementation.
     * Formats the exempted user list for the summary condition display.
     *
     * {@inheritDoc}
     */
    public function get_summary_condition(): string {
        $exempted = $this->get_exempted_usernames();
        if (empty($exempted)) {
            return get_string('summarycondition', 'factor_user', get_string('none'));
        }
        return get_string('summarycondition', 'factor_user', implode(', ', $exempted));
    }

    /**
     * Returns the list of exempted usernames from config, trimmed and filtered.
     *
     * @return array List of username strings.
     */
    public function get_exempted_usernames(): array {
        $raw = get_config('factor_user', 'usernames');
        if (empty($raw)) {
            return [];
        }
        $lines = preg_split('/[\r\n]+/', $raw);
        $usernames = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line !== '') {
                $usernames[] = $line;
            }
        }
        return $usernames;
    }
}
