
# GROUP PORTFOLIO WEBSITE

A professional and responsive group portfolio developed using
CodeIgniter 4, PHP, HTML, CSS, and JavaScript.

## Group Members

1. Carandang, Angelo T.
2. Rayos, Jeric Allen C.
3. Mcapia, Rachel L.

## Technologies Used

- PHP
- CodeIgniter 4
- HTML5
- CSS3
- JavaScript
- Git and GitHub

## Website Pages

1. Home
2. About Us
3. Contact
4. Our School
5. Developer Info

## Module Assignments

| Member | Assigned Module |
|---|---|
| Carandang, Angelo T. | Home and OOP Development |
| Rayos, Reric Allen C. | About Us and Developer Info |
| Mcapia, Rachel L. | Contact and Our School |

## Installation

1. Install XAMPP.
2. Install Composer.
3. Create a CodeIgniter 4 project.
4. Open the project folder in VS Code.
5. Clone the group repository or pull the latest changes.
6. Configure the .env file.
7. Set the application URL.
8. Run the development server.

## Running the Project

Open the terminal:

php spark serve

Open your browser:

http://localhost:8081

## Object-Oriented Programming Concepts

### 1. Encapsulation
File: app/Models/TeamMember.php

Private properties and public getter methods.

### 2. Inheritance
File: app/Models/StudentMember.php

StudentMember extends TeamMember.

### 3. Polymorphism
File: app/Models/StudentMember.php

The getRole() method overrides the inherited method.

### 4. Abstraction
File: app/Models/PortfolioInterface.php

Defines the getMembers() method contract.

File: app/Libraries/PortfolioTeam.php

Implements PortfolioInterface.

## Contact Form

The contact form uses CodeIgniter validation.
It does not save submitted information to a database.

## School Information

City College of Calapan (CCC) is a public higher education institution located in Calapan City, Oriental Mindoro, Philippines. It provides quality and accessible education to students and aims to develop knowledgeable, skilled, and responsible individuals.

The institution focuses on academic excellence, personal development, innovation, and community involvement. It offers educational opportunities that help students develop the skills and knowledge needed for their future careers.

As a student of City College of Calapan, I am proud to be part of an institution that encourages learning, creativity, discipline, and leadership.
