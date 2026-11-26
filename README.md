# Dynamic Content Website with AWS Integration

A PHP-based dynamic image upload and gallery application integrated with AWS services. Users can upload images, store them securely in Amazon S3, and maintain image records in Amazon RDS MySQL.

## Project Overview

This project demonstrates how to deploy a dynamic PHP website on AWS EC2 and integrate it with Amazon S3 and Amazon RDS.

The application provides image upload, gallery viewing, search, admin authentication, and image deletion functionality.

## Architecture

```text
                 User Browser
                      |
                      v
                 AWS EC2
              Ubuntu + Nginx
                      |
                      v
                 PHP Application
                  /         \
                 /           \
                v             v
          Amazon S3       Amazon RDS
        Image Storage     MySQL Database
```

## AWS Services Used

| AWS Service | Purpose |
|---|---|
| Amazon EC2 | Hosts the PHP application |
| Amazon S3 | Stores uploaded images |
| Amazon RDS | Stores image and user-related records |
| IAM Role | Provides secure AWS service access |
| Amazon CloudFront | Planned CDN integration (pending AWS account verification) |

## Technologies Used

- Ubuntu Linux
- Nginx Web Server
- PHP
- MySQL
- AWS SDK for PHP
- Composer
- Git and GitHub
- HTML and CSS

## Features

- Image upload with file validation
- Secure image storage in Amazon S3
- Database record storage in Amazon RDS MySQL
- Dynamic image gallery
- Search images by name
- Admin login and logout
- Delete images from S3 and database
- Session-based authentication
- CSRF protection
- Prepared SQL statements
- Temporary image file cleanup

## Application Workflow

1. User opens the website hosted on EC2.
2. User enters a name and selects an image.
3. PHP validates the uploaded file.
4. AWS SDK uploads the image to Amazon S3.
5. Image details are stored in Amazon RDS MySQL.
6. Gallery retrieves image records from RDS.
7. Presigned S3 URLs provide temporary access to private images.
8. Admin can search and delete images.

## Security Implementation

- IAM Role attached to EC2 for AWS access.
- No hardcoded AWS access keys in application code.
- S3 bucket configured as private.
- Database configuration stored outside the web root.
- Admin password hash stored outside the web root.
- Prepared statements used for database operations.
- CSRF token validation for delete requests.
- PHP upload file type and size validation.
- Nginx configured to block access to the Git repository.

## Deployment Environment

- Cloud Provider: Amazon Web Services
- Operating System: Ubuntu
- Web Server: Nginx
- Application Runtime: PHP
- Database: Amazon RDS MySQL
- Storage: Amazon S3
- AWS Region: ap-south-1 (Mumbai)

## Testing and Verification

The following components have been tested:

- Website accessibility through EC2 public IP
- PHP application execution
- Nginx service status
- PHP-FPM service status
- AWS IAM Role authentication
- S3 image upload
- RDS database connection
- Database record insertion
- Dynamic gallery display
- Image search
- Admin login and logout
- Image deletion
- PHP syntax validation

## Current Project Status

- EC2 deployment: Completed
- PHP and Nginx configuration: Completed
- S3 integration: Completed
- RDS MySQL integration: Completed
- Admin authentication: Completed
- Image upload and gallery: Completed
- CloudFront integration: Pending AWS account verification

## Conclusion

This project demonstrates practical implementation of a dynamic PHP application on AWS using EC2, S3, RDS, and IAM. It covers cloud deployment, object storage, database integration, application security, and server configuration.

---

**Project:** Dynamic Content Website with AWS Integration
**Cloud Provider:** Amazon Web Services
**Region:** Mumbai (ap-south-1)
