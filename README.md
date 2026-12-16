# Enrolment Sync - Moodle

A PHP-based enrolment synchronisation project that processes CSV exports from a Student Information System (SIS) and checks enrolment records against a PostgreSQL database.

## Tech Stack
- PHP 8.4 - Backend and CSV processing
- PostgreSQL 16 - Database
- Docker Compose - Development environment
- React, TypeScript, and Vite - Frontend

## Getting Started
### Prerequisites
- Docker Desktop
- Git

### 1. Clone the repository
```bash
git clone https://github.com/kylenurville/enrolment_sync_jaham.git
cd enrolment_sync_jaham
```

### 2. Start the containers
```bash
docker compose up -d --build
```
This starts the PHP API, PostgreSQL database, and React development environment.

### 3. Access the application
[API](http://localhost:8000)
[Frontend](http://localhost:5173)

### Database Setup
The PostgreSQL database is configured through Docker Compose.
To access the PostgreSQL terminal:
```bash
docker compose exec db psql -U sync -d sync
```
To view the enrolments table:
```bash
SELECT * FROM enrolments;
```
To exit:
```bash
\q
```
The database schema is located at:
```bash
api/database/schema.sql
```
It can be executed manually using:
```bash
docker compose exec -T db psql -U sync -d sync < api/database/schema.sql
```

## CSV Processing
1. **CSV Parsing (CsvParser)**
- Reads CSV files using PHP's fgetcsv().
- Uses a generator to process records incrementally.
- Removes a UTF-8 BOM from the first header.
- Checks for required columns.
- Allows additional columns without processing them.

2. **Row Validation (RowValidator)**
- Checks required fields.
- Normalizes email addresses by trimming whitespace and converting them to lowercase.
- Normalizes display names by trimming and collapsing repeated whitespace.
- Validates email addresses, roles, and statuses.
- Validates date formats and ensures end dates are not earlier than start dates.
- Converts valid timestamps from Pacific/Auckland to UTC.

3. **File Validation (FileValidator)**
- Detects conflicting roles for the same email and course.
- Detects duplicate enrolments within the CSV.
- Identifies later records with older source timestamps.
- Excludes invalid records from subsequent checks.
- Database Checking (DatabaseChecker)
- Checks eligible records against existing enrolments.
- Uses email and course code to identify an existing enrolment.
- Begins classifying records based on whether they already exist and their source timestamps.

## Running the Current Tests
The current validation and database checking can be tested using:
```bash
docker compose exec api php test-row-validator.php
```
The test script uses the sample CSV file:
```bash
api/enrolments_sample.csv
```

## Not Yet Implemented
- Complete database action classification (create, update, unchanged, skip, and conflict).
- Actual enrolment database writes.
- CLI import and schema creation commands.
- Dry-run functionality.
- JSON and text output formats.
- Web-based CSV upload and diff preview.
- Full handling of concurrent imports and large-file memory requirements.

## Stopping the Containers
To stop the development environment:
```bash
docker compose down
```
This preserves the PostgreSQL database volume.

To remove the database volume as well:
```bash
docker compose down -v
```
Warning: Removing the volume permanently deletes the database data stored in it.