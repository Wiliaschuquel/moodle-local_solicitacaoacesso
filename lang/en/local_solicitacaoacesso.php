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

// English strings for local_solicitacaoacesso.

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Access request';

// Capability.
$string['solicitacaoacesso:manage'] = 'Manage access requests';

// Login link / public page.
$string['requestaccess'] = 'Request access';
$string['signupintro'] = 'Fill in your details below to request an account. An administrator will review your request.';
$string['submitrequest'] = 'Send request';
$string['request_submitted'] = 'Your request has been sent. You will receive an email once it is reviewed.';
$string['backtologin'] = 'Back to login';
$string['alreadyloggedin'] = 'You are already logged in.';
$string['featuredisabled'] = 'The access request feature is currently disabled.';

// Fields / validation.
$string['workplace'] = 'Workplace';
$string['invalidemail'] = 'Please enter a valid email address.';
$string['emailexists'] = 'An account with this email already exists.';
$string['requestexists'] = 'There is already a pending request for this email.';

// Set password.
$string['setpassword'] = 'Set your password';
$string['setpasswordintro'] = 'Choose a password to finish setting up your account.';
$string['tokeninvalid'] = 'This link is invalid or has expired. Please contact the administrator.';
$string['passwordset'] = 'Your password has been set. You can now log in.';
$string['passwordsdiffer'] = 'The passwords do not match.';
$string['gotologin'] = 'Go to login';

// Management panel.
$string['managetitle'] = 'Access requests';
$string['gotopanel'] = 'Open requests panel';
$string['norequests'] = 'There are no requests for this filter.';
$string['filter_pending'] = 'Pending';
$string['filter_approved'] = 'Approved';
$string['filter_rejected'] = 'Rejected';
$string['filter_all'] = 'All';
$string['status_pending'] = 'Pending';
$string['status_approved'] = 'Approved';
$string['status_rejected'] = 'Rejected';
$string['approve'] = 'Approve';
$string['reject'] = 'Reject';
$string['viewprofile'] = 'View profile';
$string['alreadyprocessed'] = 'This request has already been processed.';
$string['confirmapprove'] = 'Approve the request from {$a->name} ({$a->email})? An account will be created and a set-password email will be sent.';
$string['approved_done'] = 'The request was approved and the user was notified.';
$string['approvetitle'] = 'Approve request';
$string['approvecourses'] = 'Courses to grant access';
$string['approvecourses_help'] = 'Optional. Select one or more courses the student will be enrolled into (manual enrolment, as Student) upon approval. Leave empty to approve without enrolling in any course.';

// Reject.
$string['rejecttitle'] = 'Reject request';
$string['applicant'] = 'Applicant';
$string['rejectreason'] = 'Reason (optional, included in the email)';
$string['confirmreject'] = 'Reject request';
$string['rejected_done'] = 'The request was rejected and the applicant was notified.';

// Settings.
$string['settings_general'] = 'General';
$string['setting_enabled'] = 'Enable access requests';
$string['setting_enabled_desc'] = 'Shows the "Request access" link on the login page and enables the public request form.';
$string['setting_notifyemails'] = 'Notification emails';
$string['setting_notifyemails_desc'] = 'Email addresses that receive new-request notifications (one per line, or separated by comma). If empty, all site administrators are notified.';
$string['setting_cohort'] = 'Cohort';
$string['setting_cohort_desc'] = 'Approved users are automatically added to this cohort. Choose "None" to skip.';
$string['setting_tokenexpiry'] = 'Set-password link validity';
$string['setting_tokenexpiry_desc'] = 'How long the set-password link in the approval email remains valid.';
$string['settings_emails'] = 'Email templates';
$string['placeholders_help'] = 'Available placeholders: {nome}, {sobrenome}, {nomecompleto}, {email}, {usuario}, {localtrabalho}, {linksenha}, {linklogin}, {painel}, {motivo}, {site}, {data}.';
$string['tpl_admin_subject'] = 'Admin notification — subject';
$string['tpl_admin_body'] = 'Admin notification — body';
$string['tpl_approved_subject'] = 'Approval email — subject';
$string['tpl_approved_body'] = 'Approval email — body';
$string['tpl_rejected_subject'] = 'Rejection email — subject';
$string['tpl_rejected_body'] = 'Rejection email — body';

// Install.
$string['profilecategory'] = 'Additional information';

// Privacy.
$string['privacy:metadata:req'] = 'Information about account access requests.';
$string['privacy:metadata:req:firstname'] = 'The first name provided in the request.';
$string['privacy:metadata:req:lastname'] = 'The last name provided in the request.';
$string['privacy:metadata:req:email'] = 'The email address provided in the request.';
$string['privacy:metadata:req:workplace'] = 'The workplace provided in the request.';
$string['privacy:metadata:req:country'] = 'The country selected in the request.';
$string['privacy:metadata:req:username'] = 'The username generated for the request.';
$string['privacy:metadata:req:timecreated'] = 'The time the request was created.';
