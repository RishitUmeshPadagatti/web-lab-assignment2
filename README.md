# Local Development Guide

## Running with Docker

You can run this application locally using the official PHP Apache image.

### 1. Start the Server
Run the following command in your terminal (from the project root):

```bash
docker run -p 8080:80 -v "$PWD":/var/www/html php:8.2-apache
```

### 2. Access the Application
Open your browser and go to:
[http://localhost:8080/](http://localhost:8080/)

### 3. Features
- **Form**: The main page (`index.html`) will load automatically.
- **Submission**: The form submits to `api/submit.php`, which is handled by the Apache server in the container.
- **File Uploads**: Uploads will work and display instantly (processed in memory/temp).