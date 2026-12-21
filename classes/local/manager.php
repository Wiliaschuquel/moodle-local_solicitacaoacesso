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
 * @package    local_solicitacaoacesso
 * @copyright  2026 wschuquel
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_solicitacaoacesso\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Core logic for the access-request workflow.
 */
class manager {

    /** @var int Pending request. */
    const STATUS_PENDING = 0;
    /** @var int Approved request. */
    const STATUS_APPROVED = 1;
    /** @var int Rejected request. */
    const STATUS_REJECTED = 2;

    /**
     * Returns the plugin config, with a fallback default.
     *
     * @param string $name
     * @param mixed $default
     * @return mixed
     */
    public static function cfg($name, $default = '') {
        $value = get_config('local_solicitacaoacesso', $name);
        if ($value === false || $value === null) {
            return $default;
        }
        return $value;
    }

    /**
     * Maps a language code to a template suffix ('pt' or 'en').
     *
     * @param string $lang
     * @return string
     */
    public static function lang_suffix($lang) {
        if (stripos((string) $lang, 'en') === 0) {
            return 'en';
        }
        return 'pt';
    }

    /**
     * Generates a unique username from an email address.
     *
     * @param string $email
     * @return string
     */
    public static function generate_username($email) {
        global $DB, $CFG;

        $local = $email;
        if (strpos($email, '@') !== false) {
            $parts = explode('@', $email);
            $local = $parts[0];
        }
        $base = \core_text::strtolower(clean_param($local, PARAM_USERNAME));
        if ($base === '') {
            $base = 'user';
        }

        $username = $base;
        $i = 1;
        while (self::username_taken($username)) {
            $username = $base . $i;
            $i++;
        }
        return $username;
    }

    /**
     * Checks whether a username is already used by a user or a pending request.
     *
     * @param string $username
     * @return bool
     */
    protected static function username_taken($username) {
        global $DB, $CFG;

        if ($DB->record_exists('user', [
            'username' => $username,
            'mnethostid' => $CFG->mnet_localhost_id,
        ])) {
            return true;
        }
        if ($DB->record_exists('local_solicitacaoacesso_req', [
            'username' => $username,
            'status' => self::STATUS_PENDING,
        ])) {
            return true;
        }
        return false;
    }

    /**
     * Returns true if a (non-deleted) account already uses this email.
     *
     * @param string $email
     * @return bool
     */
    public static function email_in_use($email) {
        global $DB, $CFG;
        return $DB->record_exists('user', [
            'email' => \core_text::strtolower(trim($email)),
            'deleted' => 0,
            'mnethostid' => $CFG->mnet_localhost_id,
        ]);
    }

    /**
     * Returns true if there is already a pending request for this email.
     *
     * @param string $email
     * @return bool
     */
    public static function pending_request_exists($email) {
        global $DB;
        return $DB->record_exists('local_solicitacaoacesso_req', [
            'email' => \core_text::strtolower(trim($email)),
            'status' => self::STATUS_PENDING,
        ]);
    }

    /**
     * Creates a new pending request and notifies the administrators.
     *
     * @param \stdClass $data data coming from the signup form.
     * @return int the new request id.
     */
    public static function create_request($data) {
        global $DB;

        $now = time();
        $email = \core_text::strtolower(trim($data->email));

        $record = new \stdClass();
        $record->firstname = trim($data->firstname);
        $record->lastname = trim($data->lastname);
        $record->email = $email;
        $record->workplace = trim($data->workplace);
        $record->country = isset($data->country) ? $data->country : '';
        $record->username = self::generate_username($email);
        $record->status = self::STATUS_PENDING;
        $record->lang = current_language();
        $record->rejectreason = null;
        $record->settoken = null;
        $record->settokenexpiry = 0;
        $record->userid = 0;
        $record->processedby = 0;
        $record->timecreated = $now;
        $record->timemodified = $now;

        $record->id = $DB->insert_record('local_solicitacaoacesso_req', $record);

        self::notify_admins($record);

        return $record->id;
    }

    /**
     * Approves a request: creates the user, assigns profile field and cohort,
     * generates a set-password token and emails the student.
     *
     * @param \stdClass $request request record.
     * @param int $adminid id of the admin performing the action.
     * @param int[] $courseids courses to enrol the student into (optional).
     * @return \stdClass the created user record.
     */
    public static function approve_request($request, $adminid, $courseids = []) {
        global $DB, $CFG;

        require_once($CFG->dirroot . '/user/lib.php');
        require_once($CFG->dirroot . '/user/profile/lib.php');

        // Create the user account (auth manual, confirmed).
        $newuser = new \stdClass();
        $newuser->auth = 'manual';
        $newuser->confirmed = 1;
        $newuser->mnethostid = $CFG->mnet_localhost_id;
        $newuser->username = $request->username;
        $newuser->email = $request->email;
        $newuser->firstname = $request->firstname;
        $newuser->lastname = $request->lastname;
        $newuser->country = !empty($request->country) ? $request->country : '';
        $newuser->lang = !empty($request->lang) ? $request->lang : $CFG->lang;
        // Random password the student never learns; they set their own via token.
        $newuser->password = random_string(20) . 'aA1!';
        $newuser->timecreated = time();

        $userid = user_create_user($newuser, true, true);

        // Save the "Local de trabalho" profile field.
        if ($DB->record_exists('user_info_field', ['shortname' => 'localtrabalho'])) {
            $profile = new \stdClass();
            $profile->id = $userid;
            $profile->profile_field_localtrabalho = $request->workplace;
            profile_save_data($profile);
        }

        // Add to a cohort if configured.
        $cohortid = (int) self::cfg('cohortid', 0);
        if ($cohortid > 0 && $DB->record_exists('cohort', ['id' => $cohortid])) {
            require_once($CFG->dirroot . '/cohort/lib.php');
            if (!$DB->record_exists('cohort_members', ['cohortid' => $cohortid, 'userid' => $userid])) {
                cohort_add_member($cohortid, $userid);
            }
        }

        // Enrol in the selected courses (manual enrolment, role student).
        self::enrol_in_courses($userid, $courseids);

        // Generate the set-password token.
        $token = random_string(32);
        $expiry = time() + (int) self::cfg('tokenexpiry', WEEKSECS);

        $request->status = self::STATUS_APPROVED;
        $request->userid = $userid;
        $request->settoken = $token;
        $request->settokenexpiry = $expiry;
        $request->processedby = $adminid;
        $request->timemodified = time();
        $DB->update_record('local_solicitacaoacesso_req', $request);

        // Email the student with the set-password link.
        $user = $DB->get_record('user', ['id' => $userid], '*', MUST_EXIST);
        self::send_student_email($request, 'approved', $user);

        return $user;
    }

    /**
     * Rejects a request and emails the student.
     *
     * @param \stdClass $request request record.
     * @param int $adminid id of the admin performing the action.
     * @param string $reason optional reason.
     * @return void
     */
    public static function reject_request($request, $adminid, $reason = '') {
        global $DB;

        $request->status = self::STATUS_REJECTED;
        $request->rejectreason = $reason;
        $request->processedby = $adminid;
        $request->timemodified = time();
        $DB->update_record('local_solicitacaoacesso_req', $request);

        self::send_student_email($request, 'rejected', null);
    }

    /**
     * Consumes a set-password token: sets the user's password and clears it.
     *
     * @param \stdClass $request request holding the token.
     * @param string $password the new plain-text password.
     * @return void
     */
    public static function set_password_from_token($request, $password) {
        global $DB, $CFG;

        require_once($CFG->dirroot . '/lib/moodlelib.php');

        $user = $DB->get_record('user', ['id' => $request->userid], '*', MUST_EXIST);
        update_internal_user_password($user, $password);

        // Make sure no forced change flag remains.
        unset_user_preference('auth_forcepasswordchange', $user);

        // Invalidate the token.
        $request->settoken = null;
        $request->settokenexpiry = 0;
        $request->timemodified = time();
        $DB->update_record('local_solicitacaoacesso_req', $request);
    }

    /**
     * Finds a valid (approved, non-expired) request by set-password token.
     *
     * @param string $token
     * @return \stdClass|false
     */
    public static function get_request_by_token($token) {
        global $DB;

        if ($token === '' || $token === null) {
            return false;
        }

        $request = $DB->get_record('local_solicitacaoacesso_req', [
            'settoken' => $token,
            'status' => self::STATUS_APPROVED,
        ]);
        if (!$request) {
            return false;
        }
        if (empty($request->settokenexpiry) || $request->settokenexpiry < time()) {
            return false;
        }
        return $request;
    }

    /**
     * Sends the notification email to the configured administrators.
     *
     * @param \stdClass $request
     * @return void
     */
    protected static function notify_admins($request) {
        global $CFG;

        $suffix = self::lang_suffix($CFG->lang);
        $subject = self::render_template(self::cfg('admin_subject_' . $suffix), $request);
        $body = self::render_template(self::cfg('admin_body_' . $suffix), $request);

        $from = \core_user::get_support_user();

        $recipients = self::get_admin_recipients();
        foreach ($recipients as $to) {
            email_to_user($to, $from, $subject, $body, self::text_to_html($body));
        }
    }

    /**
     * Sends an email to the student (approved or rejected).
     *
     * @param \stdClass $request
     * @param string $type 'approved' or 'rejected'.
     * @param \stdClass|null $user the real user (approved) or null.
     * @return void
     */
    protected static function send_student_email($request, $type, $user) {
        $suffix = self::lang_suffix($request->lang);
        $subject = self::render_template(self::cfg($type . '_subject_' . $suffix), $request);
        $body = self::render_template(self::cfg($type . '_body_' . $suffix), $request);

        $from = \core_user::get_support_user();

        if ($user) {
            $to = $user;
        } else {
            $to = self::make_recipient($request->email, trim($request->firstname . ' ' . $request->lastname));
        }

        email_to_user($to, $from, $subject, $body, self::text_to_html($body));
    }

    /**
     * Returns the list of recipient user objects for admin notifications.
     *
     * @return \stdClass[]
     */
    protected static function get_admin_recipients() {
        $raw = trim((string) self::cfg('notifyemails', ''));
        $recipients = [];

        if ($raw !== '') {
            $emails = preg_split('/[\s,;]+/', $raw);
            foreach ($emails as $email) {
                $email = trim($email);
                if ($email !== '' && validate_email($email)) {
                    $recipients[] = self::make_recipient($email, $email);
                }
            }
        }

        // Fallback: site administrators.
        if (empty($recipients)) {
            $recipients = get_admins();
        }

        return $recipients;
    }

    /**
     * Builds a lightweight user object suitable for email_to_user() for an
     * address that may not correspond to a real account.
     *
     * @param string $email
     * @param string $name
     * @return \stdClass
     */
    protected static function make_recipient($email, $name = '') {
        static $counter = 0;
        $counter--;

        $u = new \stdClass();
        $u->id = $counter; // Negative, non-zero: not a real user.
        $u->email = $email;
        $u->firstname = ($name !== '') ? $name : $email;
        $u->lastname = '';
        $u->firstnamephonetic = '';
        $u->lastnamephonetic = '';
        $u->middlename = '';
        $u->alternatename = '';
        $u->username = '';
        $u->maildisplay = 1;
        $u->mailformat = 1;
        $u->deleted = 0;
        $u->suspended = 0;
        $u->auth = 'manual';
        $u->emailstop = 0;
        return $u;
    }

    /**
     * Enrols a user into the given courses using manual enrolment as student.
     *
     * Silently skips courses that don't exist, the site home, and (per course)
     * any failure, so one bad course never aborts an approval already made.
     *
     * @param int $userid
     * @param int[] $courseids
     * @return void
     */
    protected static function enrol_in_courses($userid, $courseids) {
        global $DB, $CFG;

        if (empty($courseids)) {
            return;
        }

        require_once($CFG->dirroot . '/lib/enrollib.php');

        $manual = enrol_get_plugin('manual');
        if (!$manual) {
            return; // Manual enrolment disabled site-wide.
        }

        // Resolve the student role id.
        $roleid = null;
        $studentroles = get_archetype_roles('student');
        if (!empty($studentroles)) {
            $firstrole = reset($studentroles);
            $roleid = $firstrole->id;
        }

        foreach ($courseids as $courseid) {
            $courseid = (int) $courseid;
            if ($courseid <= 0 || $courseid == SITEID) {
                continue;
            }
            if (!$DB->record_exists('course', ['id' => $courseid])) {
                continue;
            }

            try {
                $instance = $DB->get_record('enrol',
                    ['courseid' => $courseid, 'enrol' => 'manual'], '*', IGNORE_MULTIPLE);

                if (!$instance) {
                    $course = get_course($courseid);
                    $instanceid = $manual->add_default_instance($course);
                    if ($instanceid) {
                        $instance = $DB->get_record('enrol', ['id' => $instanceid]);
                    }
                }

                if ($instance) {
                    if ($roleid) {
                        $manual->enrol_user($instance, $userid, $roleid);
                    } else {
                        $manual->enrol_user($instance, $userid);
                    }
                }
            } catch (\Exception $e) {
                // Skip this course; keep going.
                debugging('local_solicitacaoacesso: enrol failed for course ' . $courseid
                    . ': ' . $e->getMessage(), DEBUG_DEVELOPER);
            }
        }
    }

    /**
     * Replaces the template placeholders with the request data.
     *
     * @param string $template
     * @param \stdClass $request
     * @return string
     */
    public static function render_template($template, $request) {
        global $SITE;

        $template = (string) $template;

        $loginurl = (new \moodle_url('/login/index.php'))->out(false);
        $panelurl = (new \moodle_url('/local/solicitacaoacesso/manage.php'))->out(false);

        $passwordurl = '';
        if (!empty($request->settoken)) {
            $passwordurl = (new \moodle_url('/local/solicitacaoacesso/setpassword.php',
                ['token' => $request->settoken]))->out(false);
        }

        $replacements = [
            '{nome}'          => $request->firstname,
            '{sobrenome}'     => $request->lastname,
            '{nomecompleto}'  => trim($request->firstname . ' ' . $request->lastname),
            '{email}'         => $request->email,
            '{usuario}'       => $request->username,
            '{localtrabalho}' => $request->workplace,
            '{linksenha}'     => $passwordurl,
            '{linklogin}'     => $loginurl,
            '{painel}'        => $panelurl,
            '{motivo}'        => isset($request->rejectreason) ? (string) $request->rejectreason : '',
            '{site}'          => format_string($SITE->fullname),
            '{data}'          => userdate($request->timecreated),
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    /**
     * Simple plain-text to HTML conversion for the HTML part of emails.
     *
     * @param string $text
     * @return string
     */
    protected static function text_to_html($text) {
        return text_to_html($text, false, false, true);
    }

    /**
     * Human-readable status label.
     *
     * @param int $status
     * @return string
     */
    public static function status_label($status) {
        switch ((int) $status) {
            case self::STATUS_APPROVED:
                return get_string('status_approved', 'local_solicitacaoacesso');
            case self::STATUS_REJECTED:
                return get_string('status_rejected', 'local_solicitacaoacesso');
            default:
                return get_string('status_pending', 'local_solicitacaoacesso');
        }
    }
}
