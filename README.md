<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Laravel Library System

## Overview

The system demonstrates the implementation of three core database relationships:

- one-to-one
- One-to-Many
- Many-to-Many (using a Pivot Table)

## Database Structure

### Tables and Fields

#### Books
- id(PK
- author_id (FK)
- title

### ISBNs
- id(PK)
- book_id(PK,Unique)
- isbn_number(unique)

### Authors
- id(PK)
- first_name
- last_name

### Categories
- id (PK)
- name
- timestamps
### Book_Category(Pivot Table)
-id(PK)
- book_id(FK)
- category_id(FK)

## Relationships Implemented

### One-to-One Relationship
Book ↔ ISBN










