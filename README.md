# Student Management API

A simple REST-style backend API built with PHP and MySQL for managing student records.

This project was built as a practice project to learn how a React frontend communicates with a PHP backend and MySQL database using HTTP requests.

## Features

- Get all students
- Get a student by ID
- Add a new student
- Update a student's name
- Delete a student
- HTTP status codes for success and error responses
- JSON request and response handling
- Prepared SQL statements
- CORS configuration for the React frontend

## Tech Stack

- PHP
- MySQL
- Apache / XAMPP
- React frontend
- Fetch API
- Git & GitHub

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/test.php` | Get all students |
| GET | `/test.php?id=1` | Get a student by ID |
| POST | `/test.php` | Add a student |
| PUT | `/test.php?id=1` | Update a student |
| DELETE | `/test.php?id=1` | Delete a student |

## Example Requests

### Add Student

```json
{
  "Name": "Allen"
}