CREATE TABLE enrolments (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email TEXT NOT NULL,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL,
    course_code TEXT NOT NULL,
    role TEXT NOT NULL,
    starts_at TIMESTAMPTZ NOT NULL,
    ends_at TIMESTAMPTZ NOT NULL,
    status TEXT NOT NULL,
    source_updated_at TIMESTAMPTZ NOT NULL,

    CONSTRAINT enrolments_email_normalized
        CHECK (email = LOWER(BTRIM(email))),

    CONSTRAINT enrolments_person_course_unique
        UNIQUE (email, course_code),

    CONSTRAINT enrolments_role_valid
        CHECK (role IN ('student', 'teacher', 'assistant')),

    CONSTRAINT enrolments_status_valid
        CHECK (status IN ('active', 'suspended')),

    CONSTRAINT enrolments_dates_valid
        CHECK (ends_at >= starts_at)
);