<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Laravel Library System

## Table of Contents
- [Overview](#overview)
- [Database Structure](#database-structure)
  - [Tables and Fields](#tables-and-fields)
    - [Books](#books)
    - [ISBNs](#isbns)
    - [Authors](#authors)
    - [Categories](#categories)
    - [Book Category (Pivot Table)](#book-category-pivot-table)
      
- [Relationships Implemented](#relationships-implemented)
  - [One-to-One Relationship](#one-to-one-relationship)
  - [One-to-Many Relationship](#one-to-many-relationship)
  - [Many-to-Many Relationship](#many-to-many-relationship)
 
- [ERD (Entity Relationship Diagram)](#erd-entity-relationship-diagram)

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

#### ISBNs
- id(PK)
- book_id(PK,Unique)
- isbn_number(unique)

#### Authors
- id(PK)
- first_name
- last_name

#### Categories
- id (PK)
- name
- timestamps
#### Book_Category(Pivot Table)
- id(PK)
- book_id(FK)
- category_id(FK)

## Relationships Implemented

#### One-to-One Relationship
Book ↔ ISBN
- Each book has one ISBN
- Each ISBN belongs to one book
- Enforced using a unique foreign key (book_id) in the ISBN table

#### One-to-Many Relationship
Author → Books
- Author → Books
- Each book belongs to one author

#### Many-to-Many Relationship
Book ↔ Category
- A book can belong to multiple categories
- A category can contain multiple books
- Implemented using a pivot table (book_category)

## ERD (Entity Relationship Diagram)

<img width="778" height="384" alt="Screenshot 2026-04-04 114106" src="https://github.com/user-attachments/assets/88ca1e7b-8565-4c96-a399-506fb7e2d898" />














