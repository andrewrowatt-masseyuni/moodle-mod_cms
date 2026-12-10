# Changelog — Fork of catalyst/moodle-mod_cms

This file records fork-specific changes. All notable changes to this fork will be documented in this file.

The fork is based on upstream branch `MOODLE_401_STABLE` (Moodle 4.1 to 5.2), as of commit db820c5.

## [Unreleased]
### Added
- A 'Checkbox values' setting for each content type. With 'True/false', checkbox fields in 'Custom fields' and
  'User designed list' are given to templates as true/false, so they can show or hide content with
  `{{#flag}}...{{/flag}}` and `{{^flag}}...{{/flag}}`. With 'Yes/No text', they are given as 'Yes'/'No' as before,
  which always counts as true. (Issue: https://github.com/andrewrowatt-masseyuni/moodle-mod_cms/issues/1)
  - New content types made with the form default to 'True/false'.
  - Existing content types (on upgrade), types imported from files without the setting, and types made in code
    default to 'Yes/No text', so their output does not change.
  - With 'True/false', printing a checkbox directly (`{{flag}}`) outputs `1` or `0` instead of 'Yes'/'No'.
  - With 'True/false', previews tick a 'Custom fields' checkbox, and use the 'Checked by default' setting of a
    'User designed list' checkbox.
  - The setting is included in content type exports and activity backups. New database field
    `cms_types.checkboxformat` (upgrade step 2024090324).

### Changed
- The template variable list shows true/false values only as sections, not also as plain variables.

### Fixed
- The test data generator now clears its cached user list categories between tests, which caused
  "Category not found" when more than one test in a class created user list fields.

---

Notes
- When a change is accepted upstream, add a short cross-reference like: "Merged upstream in catalyst/moodle-mod_cms commit <sha>."
