# Dynamic Image Upload Website with AWS Integration

## Project Overview

This project is a PHP-based dynamic image upload website deployed on AWS EC2.

Users can upload images through a web interface. Uploaded images are stored in a private Amazon S3 bucket, while image details are saved in an Amazon RDS MySQL database.

The application also provides an admin panel with login, logout, image gallery, search, and delete functionality.

## Architecture

```text
                  User
                   |
                   v
             Web Browser
                   |
                   v
             AWS EC2 Instance
              Ubuntu Server
                   |
                   v
             Nginx Web Server
                   |
                   v
              PHP Application
                   |
          +--------+--------+
          |                 |
          v                 v
      Amazon S3         Amazon RDS
    Image Storage      MySQL Database
          |                 |
          +--------+--------+
                   |
                   v
             Image Gallery
```

## AWS Services Used

### 1. Amazon EC2
- Hosted the PHP web application.
- Used Ubuntu as the operating system.
- Installed and configured Nginx and PHP-FPM.
- Handled incoming HTTP requests.

### 2. Amazon S3
- Stores uploaded images.
- Uses a private S3 bucket.
- Public access is blocked.
- Images are accessed through pre-signed URLs.

### 3. Amazon RDS
- Used MySQL as the database engine.
- Stores image information such as ID, name, S3 URL and CDN URL.
- Database connectivity is restricted to the EC2 security group.

### 4. AWS IAM
- Created an EC2 IAM Role.
- Attached permissions for S3 access.
- Used IAM Role credentials instead of hardcoding AWS access keys.

## Technologies Used

| Category | Technologies |
|---|---|
| Cloud Platform | AWS |
| Compute | Amazon EC2 |
| Storage | Amazon S3 |
| Database | Amazon RDS MySQL |
| Operating System | Ubuntu Linux |
| Web Server | Nginx |
| Backend | PHP |
| Database Connectivity | MySQLi |
| AWS SDK | AWS SDK for PHP |
| Dependency Management | Composer |
| Security | IAM Role, Private S3, Prepared Statements, CSRF Tokens |

## Application Features

### 1. Image Upload
- Upload images using an HTML form.
- Validate image MIME type.
- Restrict upload size to 10 MB.
- Generate unique image filenames.
- Upload images to Amazon S3.

### 2. Dynamic Image Gallery
- Retrieve image records from RDS.
- Generate pre-signed S3 URLs.
- Display uploaded images dynamically.

### 3. Admin Login
- Password verification using PHP password hashing.
- Session-based authentication.
- Session ID regeneration after successful login.

### 4. Admin Logout
- Destroys the active admin session.
- Redirects the administrator to the login page.

### 5. Search Functionality
- Search uploaded images by name.
- Uses prepared SQL statements.

### 6. Delete Functionality
- Delete selected image objects from S3.
- Delete corresponding records from RDS.
- Uses CSRF token validation.

## Project Workflow

1. The administrator logs into the website.
2. The image upload form accepts the image and name.
3. PHP validates the uploaded file.
4. The image is uploaded to Amazon S3 using the EC2 IAM Role.
5. Image information is inserted into the RDS MySQL database.
6. The gallery retrieves image records from RDS.
7. PHP generates pre-signed URLs to display private S3 images.
8. The administrator can search or delete uploaded images.

## Deployment Environment

- Cloud Provider: AWS
- Region: Asia Pacific (Mumbai) – ap-south-1
- Operating System: Ubuntu
- Web Server: Nginx
- PHP: PHP 8.5
- Database: Amazon RDS MySQL
- Storage: Amazon S3

## Deployment Steps

### Step 1: Launch EC2 Instance

- Launch an Ubuntu EC2 instance.
- Configure the required security group.
- Allow HTTP traffic on port 80.
- Connect using EC2 Instance Connect.

### Step 2: Install Required Packages

```bash
sudo apt update

sudo apt install nginx php-fpm php-mysql php-curl php-xml php-mbstring php-zip unzip curl git composer awscli mysql-client -y
```

### Step 3: Configure Nginx and PHP-FPM

- Configure Nginx as the web server.
- Configure PHP-FPM to process PHP files.
- Verify the configuration.

```bash
sudo nginx -t

sudo systemctl restart nginx
```

### Step 4: Clone the Repository

```bash
git clone https://github.com/dhokareruchita20/Dynamic-content-website-with-aws-integration.git
```

### Step 5: Install AWS SDK

```bash
sudo composer require aws/aws-sdk-php
```

### Step 6: Configure S3

- Create a private S3 bucket.
- Keep Block Public Access enabled.
- Create an IAM Role for EC2.
- Attach the required S3 permissions.
- Associate the IAM Role with the EC2 instance.

### Step 7: Configure RDS

- Create an Amazon RDS MySQL database.
- Configure database security group access from EC2.
- Create the application database and table.

```sql
CREATE DATABASE instagram;

USE instagram;

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    s3url TEXT,
    cdnurl TEXT
);
```

### Step 8: Configure Database Credentials

Create a private configuration file outside the web root:

```text
/var/www/private/db_config.php
```

Store the database host, port, database name, username and password in this file.

Do not upload database credentials to GitHub.

### Step 9: Test the Application

- Open the EC2 public IPv4 address in a browser.
- Login to the admin panel.
- Upload an image.
- Verify the image in S3.
- Verify the database record in RDS.
- Check the dynamic gallery.
- Test search and delete functionality.

## Security Implementation

- Private S3 bucket with Block Public Access enabled.
- EC2 IAM Role for AWS authentication.
- Database credentials stored outside the web root.
- Password verification using password_hash() and password_verify().
- Prepared statements to reduce SQL injection risk.
- File MIME type validation.
- File size restriction.
- Session-based authentication.
- CSRF token validation for delete requests.
- HTTP-only session cookies.

**Production security improvements still recommended:**
- Configure HTTPS.
- Replace broad S3 permissions with a bucket-specific IAM policy.
- Add login rate limiting.
- Store admin password hashes outside publicly accessible source code.

## Testing and Verification

| Test | Result |
|---|---|
| EC2 deployment | Successful |
| Nginx configuration | Successful |
| PHP-FPM service | Running |
| PHP syntax validation | Successful |
| S3 connection | Successful |
| Image upload to S3 | Successful |
| RDS connection | Successful |
| Database record insertion | Successful |
| Dynamic image gallery | Successful |
| Search functionality | Successful |
| Admin login/logout | Successful |
| Image deletion | Tested |
| Local HTTP response | HTTP 200 OK |

## Current Status and Future Improvements

- Application successfully deployed on AWS EC2.
- Amazon S3 and Amazon RDS integration completed.
- CloudFront CDN configuration is pending AWS account verification.
- HTTPS configuration is a future improvement.
- Additional improvements can include monitoring, automated backups and more restrictive IAM permissions.

## Conclusion

This project demonstrates the deployment of a dynamic PHP web application on AWS using EC2, S3, RDS and IAM.

It provides practical experience with Linux server administration, web server configuration, cloud storage, database integration, IAM roles, application security and AWS deployment workflows.
