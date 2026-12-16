This document records the assumptions, design choices, and implementation decisions made during the development of Enrolment Sync - Moodle, including areas where the project brief leaves room for interpretation.

## 1. Database Design
### 1.1 Single enrolments table instead of separate people and enrolments table

**Initial approach:** The first schema design used two tables: people and enrolments.

**Reason for changing the design:** Separating people and enrolments would introduce additional complexity into the import process:
- Every incoming row would require finding or creating a person first.
- Person updates would need to be handled separately from enrolment updates.
- More database operations would be required.
- Diff comparisons would involve additional lookup and update logic.

**Decision:** Use a single enrolments table containing both personal information and enrolment details.

This keeps the database structure simpler, makes CSV importing and diff comparisons more straightforward, reduces database operations, and is easier to maintain for the scope of this project.

## 2. CSV Processing

### 2.1 Additional notes column

**Ambiguity:** The provided sample CSV contains a notes column as its last column, but notes is not included in the specified input fields.

**Decision:** Treat notes as an additional column and ignore it during processing. Only the required columns defined in the brief are used.

This also allows the parser to accept other additional columns without requiring changes to the implementation.

### 2.2 CSV header assumption

**Assumption:** All CSV files contain a header row on physical line 1.

**Decision:** Treat the first row as the header and begin processing data from the following row. Reported line numbers for import results exclude the header row.

### 2.3 Streaming CSV processing using yield

**Decision:** Use a generator with yield in the parse() method of CsvParser instead of returning an array containing all parsed records.

This allows records to be processed incrementally rather than loading the entire CSV file into memory at once.

This is intended to help reduce memory consumption when processing large CSV files.

## 3. Validation and Data Normalization

### 3.1 Unsupported roles and statuses

**Ambiguity:** The brief defines the allowed roles and statuses but does not specify reason codes for unsupported values. The CLI output specification also provides an explicit list of allowed reason codes that does not include invalid_role or invalid_status.

**Decision:**
- Reject unsupported roles and statuses during row validation.
- Use invalid_role and invalid_status as internal validation reasons in RowValidator.
- Map these reasons to missing_field in the CLI output to remain within the explicitly provided reason-code vocabulary.
- This is not a perfect semantic match, but it avoids introducing reason codes that could violate the output specification.
- The additional internal validation reasons were introduced as a precaution to protect data integrity, even though they were not explicitly specified in the brief.

### 3.2 Display name normalization

**Ambiguity:** The brief requires display names to be normalized but does not specify capitalization rules.

**Decision:** Remove leading and trailing whitespace and collapse repeated internal whitespace while preserving the original capitalization.

Names are not automatically converted to title case because people may have different capitalization conventions, such as McDonald and O'Connor.

This approach normalizes unnecessary whitespace without potentially altering the intended spelling of names.