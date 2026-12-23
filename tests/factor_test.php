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

use PHPUnit\Framework\Attributes\CoversClass;

/**
 * Tests for user exemption factor.
 *
 * @package     factor_user
 * @copyright   Catalyst IT
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(factor::class)]
final class factor_test extends \advanced_testcase {
    /**
     * Tests that a user in the exemption list receives STATE_PASS.
     */
    public function test_exempted_user_passes(): void {
        $this->resetAfterTest();

        $user = $this->getDataGenerator()->create_user(['username' => 'integration_account']);
        $this->setUser($user);

        set_config('enabled', 1, 'factor_user');
        set_config('usernames', "integration_account\nother_account", 'factor_user');

        $factor = \tool_mfa\plugininfo\factor::get_factor('user');
        $this->assertEquals(\tool_mfa\plugininfo\factor::STATE_PASS, $factor->get_state());
    }

    /**
     * Tests that a user NOT in the exemption list receives STATE_NEUTRAL.
     */
    public function test_non_exempted_user_is_neutral(): void {
        $this->resetAfterTest();

        $user = $this->getDataGenerator()->create_user(['username' => 'regular_user']);
        $this->setUser($user);

        set_config('enabled', 1, 'factor_user');
        set_config('usernames', "integration_account\nother_account", 'factor_user');

        $factor = \tool_mfa\plugininfo\factor::get_factor('user');
        $this->assertEquals(\tool_mfa\plugininfo\factor::STATE_NEUTRAL, $factor->get_state());
    }

    /**
     * Tests that an empty config results in STATE_NEUTRAL for all users.
     */
    public function test_empty_config_is_neutral(): void {
        $this->resetAfterTest();

        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        set_config('enabled', 1, 'factor_user');
        set_config('usernames', '', 'factor_user');

        $factor = \tool_mfa\plugininfo\factor::get_factor('user');
        $this->assertEquals(\tool_mfa\plugininfo\factor::STATE_NEUTRAL, $factor->get_state());
    }

    /**
     * Tests get_exempted_usernames parses usernames correctly,
     * including trimming whitespace and ignoring blank lines.
     */
    public function test_get_exempted_usernames(): void {
        $this->resetAfterTest();

        set_config('enabled', 1, 'factor_user');
        set_config('usernames', "  account1  \naccount2\n\n  \naccount3\r\naccount4", 'factor_user');

        $factor = \tool_mfa\plugininfo\factor::get_factor('user');
        $usernames = $factor->get_exempted_usernames();

        $this->assertCount(4, $usernames);
        $this->assertContains('account1', $usernames);
        $this->assertContains('account2', $usernames);
        $this->assertContains('account3', $usernames);
        $this->assertContains('account4', $usernames);
    }

    /**
     * Tests get_summary_condition with exempted users.
     */
    public function test_get_summary_condition_with_users(): void {
        $this->resetAfterTest();

        set_config('enabled', 1, 'factor_user');
        set_config('usernames', "integration_account\nservice_user", 'factor_user');

        $factor = \tool_mfa\plugininfo\factor::get_factor('user');
        $condition = $factor->get_summary_condition();

        $this->assertStringContainsString('integration_account', $condition);
        $this->assertStringContainsString('service_user', $condition);
    }

    /**
     * Tests get_summary_condition when no users are configured.
     */
    public function test_get_summary_condition_empty(): void {
        $this->resetAfterTest();

        set_config('enabled', 1, 'factor_user');
        set_config('usernames', '', 'factor_user');

        $factor = \tool_mfa\plugininfo\factor::get_factor('user');
        $condition = $factor->get_summary_condition();

        $this->assertStringContainsString(get_string('none'), $condition);
    }
}
