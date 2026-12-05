<?php
// This file is part of Moodle - https://moodle.org/
/**
 * Preserve native resource availability in the activity settings form.
 *
 * @package local_frontpage
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license 108design source-available software license; see LICENSE.md
 */
namespace local_frontpage\local;

defined('MOODLE_INTERNAL') || die();

/** Adapt only initial display to Moodle's native available-in-hidden-section choice. */
final class native_resource_form {
    /**
     * Adapt only an existing editable resource's initial native visibility choice.
     *
     * @param \moodleform_mod $moduleform Native activity form.
     * @param \MoodleQuickForm $form Native form controls.
     * @return void
     */
    public static function prepare(\moodleform_mod $moduleform, \MoodleQuickForm $form): void {
        // Submitted values, validation, frozen values and explicit Hide choices remain Moodle's responsibility.
        if ($moduleform->is_submitted() || !$form->elementExists('visible')) {
            return;
        }
        $cm = $moduleform->get_coursemodule();
        if (!$cm || empty($cm->id) || empty($cm->visible) || !empty($cm->visibleoncoursepage)) {
            return;
        }
        $section = course_resource_manager::get_hidden_resource_section((int)$cm->course);
        if (!$section || (int)$section->id !== (int)$cm->section) {
            return;
        }
        $element = $form->getElement('visible');
        if ($element->getType() !== 'modvisible' || $element->isFrozen()
                || !in_array(-1, array_map('intval', $element->getSelected() ?? []), true)) {
            return;
        }
        // -1 is the standalone stealth value, absent from the native hidden-section menu (0/1).
        // 1 is its existing "available, not on course page" choice here. This changes no stored course data.
        $element->setSelected(1);
    }
}
