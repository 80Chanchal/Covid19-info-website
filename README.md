# COVID-19 Information Portal

A web-based platform that provides real-time COVID-19 statistics, prevention tips, and community discussion features.

## Features

- Real-time COVID-19 statistics dashboard
- User registration and authentication
- Community discussion forum
- Prevention tips and health guidelines
- Responsive design for all devices
- Secure comment management system

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP Server

## Installation

1. Clone the repository:
```bash
git clone https://github.com/[your-username]/covid19-info-website.git
```

2. Import the database:
- Start XAMPP and ensure MySQL service is running
- Open phpMyAdmin (http://localhost/phpmyadmin)
- Create a new database named 'covid19_db'
- Import the `database.sql` file

3. Configure the database connection:
- Open `db.php`
- Update the database credentials if needed

4. Start the application:
- Place the project folder in your XAMPP's htdocs directory
- Access the website through: http://localhost/covid19_info_website

## Usage

1. Register a new account or login with existing credentials
2. View latest COVID-19 statistics on the dashboard
3. Participate in community discussions
4. Access prevention tips and health guidelines

## Security Features

- Password hashing
- SQL injection prevention
- XSS attack prevention
- Secure session management

## Contributing

1. Fork the repository
2. Create a new branch
3. Make your changes
4. Submit a pull request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Acknowledgments

- Font Awesome for icons
- W3Schools for references
- PHP and MySQL documentation