# Overview

AI tools were used as development assistants throughout the Enrolment Sync - Moodle project. They helped clarify unfamiliar concepts, explore implementation approaches, review code, and troubleshoot errors.

AI-generated suggestions were treated as references rather than final solutions. I reviewed the proposed code, tested its behavior, and consulted official documentation when necessary.

## Where AI Tools Helped
1. Understanding Requirements and Planning
2. PHP Implementation and Code Explanation
3. Debugging and Testing
4. Documentation

## Incorrect AI Output
### fgetcsv() parameters and escape handling
**Issue encountered:** An initial AI-generated implementation used fgetcsv($file) without explicitly providing the required parameters.

During testing, PHP also displayed a terminal warning indicating that the $escape parameter must be provided because its default value is changing.

**How it was identified:** Since fgetcsv() was entirely new to me, I consulted the official PHP documentation to understand its parameters and behavior.

**Decision:** Explicitly provide the delimiter, enclosure, and escape parameters when calling fgetcsv():

fgetcsv($file, null, ',', '"', '');

An empty escape string is used to avoid relying on the default escape behavior and to support CSV-style doubled quote escaping.

**What I learned:** AI-generated code can be useful, but it should not be assumed to be correct. Testing the implementation, understanding error messages, and verifying behavior against official documentation are important parts of the development process.