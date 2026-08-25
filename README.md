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
```
### Update Student
```json
{
  "Name": "John"
}
```
### Example Response
### Successful Student Creation
```json
{
  "id": 1,
  "Name": "Allen"
}
```
### Error Response
```json
{
  "message": "Student Name is required"
}
```
| HTTP Status Code | Meaning                 |
| ----------- | ---------------------------- |
| 200         | Request successful           |
| 201         | Student created successfully |
| 400         | Invalid request              |
| 404         | Student not found            |
| 500         | Server/database error        |

### Database Setup
### Create a MySQL database named: 
    practice_app

### Then create the students table:
```SQL
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(255) NOT NULL
);
```
### Local Setup
1. Install XAMPP

Install XAMPP and start:
Apache
MySQL
2. Clone the Repository

Place the project inside the XAMPP htdocs directory: 
xampp/htdocs/practice-api
3. Configure the Database

Create a local file named: config.php
```php
<?php

$Host = "localhost";
$Username = "root";
$Password = "YOUR_PASSWORD";
$Database = "practice_app";
?>
```
4. Start the API

The API will be available at:http://localhost/practice-api/test.php

### Project Structure
practice-api/
├── .gitignore
├── README.md
├── test.php
└── config.php        # Local only, not included in GitHub

### Frontend

This API is designed to work with a React frontend.

The frontend communicates with the API using the JavaScript fetch() API and HTTP methods such as:

GET
POST
PUT
DELETE
### What I Learned

Through this project, I practiced:

Building CRUD APIs with PHP
Connecting PHP to MySQL
Using prepared SQL statements
Handling JSON requests and responses
Working with HTTP methods and status codes
Connecting a React frontend to a PHP backend
Handling CORS
Managing frontend state after API operations
Using Git and GitHub
Keeping database credentials out of the repository

### Future Improvements

### Possible improvements for the project include:

Better input validation
Improved error handling
API authentication
Pagination
Search and filtering
Improved API routing
Deployment to a production server

### Author
Allen - Built as a learning project while practicing full-stack web development.
