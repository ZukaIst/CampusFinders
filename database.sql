/*
    CampusFinders
    File: database.sql
    Branch: main

    PURPOSE:
    Defines the shared MySQL database structure.

    DATABASE NAME:
    campus_finders

    REQUIRED TABLES:

    1. users
       - id
       - name
       - email
       - password
       - created_at

    2. items
       - id
       - user_id
       - name
       - description
       - type
       - category
       - location
       - item_date
       - contact_info
       - status
       - created_at
       - updated_at

    REQUIREMENTS:
    - Each table must have a primary key named id.
    - User email addresses must be unique.
    - Passwords must have enough space to store hashed passwords.
    - The items table must reference the users table using user_id.
    - Each item must belong to a registered user.
    - Report types must be lost or found.
    - Report statuses must be open or resolved.
    - New reports should have an open status by default.

    IMPORTANT:
    - All team members must use the same database structure.
    - Do not rename or add columns without discussing it with the team.
    - Do not include real user information or passwords in this file.
    - Discuss database changes before updating the shared repository.
*/