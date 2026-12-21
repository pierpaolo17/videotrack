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
 * Render the activity acknowledgement at the teacher-selected position.
 *
 * @package    mod_videotrack
 * @copyright  2026 VideoTrack contributors
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if (\mod_videotrack\local\acknowledgement::is_enabled($videotrack)) {
    echo html_writer::start_tag('section', [
        'class' => 'videotrack-acknowledgement mt-4 mb-2',
        'aria-labelledby' => 'videotrack-acknowledgement-title',
    ]);
    echo html_writer::tag(
        'h3',
        get_string('acknowledgement:heading', 'mod_videotrack'),
        ['id' => 'videotrack-acknowledgement-title', 'class' => 'h5 mb-2']
    );
    echo html_writer::div(
        format_text(
            (string)$videotrack->acknowledgementtext,
            (int)$videotrack->acknowledgementformat,
            ['context' => $context, 'trusted' => false]
        ),
        'videotrack-acknowledgement-statement mb-3'
    );
    if ($acknowledgementrecord) {
        echo $OUTPUT->notification(
            get_string('acknowledgement:confirmedat', 'mod_videotrack', userdate(
                (int)$acknowledgementrecord->timeconfirmed,
                get_string('strftimedatetimeshort', 'langconfig')
            )),
            \core\output\notification::NOTIFY_SUCCESS
        );
    } else if (!$islearner) {
        echo $OUTPUT->notification(
            get_string('error:learnertrackingstaff', 'mod_videotrack'),
            \core\output\notification::NOTIFY_INFO
        );
    } else if (isguestuser()) {
        echo $OUTPUT->notification(
            get_string('acknowledgement:guestunavailable', 'mod_videotrack'),
            \core\output\notification::NOTIFY_INFO
        );
    } else {
        if ($acknowledgementrequiresend && !$acknowledgementcanconfirm) {
            echo html_writer::div(
                get_string('acknowledgement:pendingvideoend', 'mod_videotrack'),
                'alert alert-info',
                ['id' => 'videotrack-acknowledgement-pending', 'role' => 'status']
            );
        }
        $form = html_writer::start_tag('form', [
            'method' => 'post',
            'action' => (new moodle_url('/mod/videotrack/view.php', ['id' => $cm->id]))->out(false),
            'class' => 'videotrack-acknowledgement-form',
            'id' => 'videotrack-acknowledgement-form',
        ]);
        $form .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'sesskey',
            'value' => sesskey(),
        ]);
        $form .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => 'ackaction',
            'value' => 'confirm',
        ]);
        $form .= html_writer::start_div('form-check mb-3');
        $checkboxattributes = [
            'type' => 'checkbox',
            'name' => 'ackconfirm',
            'id' => 'id_ackconfirm',
            'value' => 1,
            'class' => 'form-check-input',
            'required' => 'required',
        ];
        if (!$acknowledgementcanconfirm) {
            $checkboxattributes['disabled'] = 'disabled';
            $checkboxattributes['aria-describedby'] = 'videotrack-acknowledgement-pending';
        }
        $form .= html_writer::empty_tag('input', $checkboxattributes);
        $form .= html_writer::label(
            get_string('acknowledgement:checkboxlabel', 'mod_videotrack'),
            'id_ackconfirm',
            false,
            ['class' => 'form-check-label']
        );
        $form .= html_writer::end_div();
        $buttonattributes = [
            'type' => 'submit',
            'class' => 'btn btn-primary',
            'id' => 'videotrack-acknowledgement-submit',
        ];
        if (!$acknowledgementcanconfirm) {
            $buttonattributes['disabled'] = 'disabled';
        }
        $form .= html_writer::tag(
            'button',
            get_string('acknowledgement:confirmbutton', 'mod_videotrack'),
            $buttonattributes
        );
        echo $form . html_writer::end_tag('form');
    }
    echo html_writer::tag(
        'p',
        get_string('acknowledgement:privacyhint', 'mod_videotrack'),
        ['class' => 'small text-muted mt-3 mb-0']
    );
    echo html_writer::end_tag('section');
}
