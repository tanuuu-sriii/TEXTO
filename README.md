# TEXTO
An online messaging application
Project Overview

The TEXTO Web Messaging Application is a web-based chat system that allows users to communicate with each other through a simple and interactive messaging interface. The application demonstrates how modern messaging platforms can be built using basic web technologies such as PHP, MySQL, HTML, and CSS.

The system enables users to register, log in, view available contacts, and exchange messages in real time-like chat conversations. Messages are stored in a MySQL database and displayed in a structured chat interface similar to modern messaging applications.

The project also includes additional features such as unread message notifications, session-based authentication, logout functionality, and a clean messaging interface, providing users with a smooth communication experience.

Features
User Authentication

Secure user registration and login system using PHP sessions and MySQL database.

Messaging System

Users can send and receive text messages using a sender–receiver chat model.

Contact List

Displays all registered users, allowing users to select a contact and start a conversation.

Unread Message Notifications

Shows a notification badge indicating the number of unread messages from a contact.

Chat Interface

Messages are displayed in a two-sided chat layout, where sent messages and received messages appear on opposite sides.

Logout System

Secure logout functionality that destroys the user session and redirects to the login page.

Modern Chat UI

Simple messaging interface styled with HTML and CSS, including icons for audio and video calls.

Database Integration

All users and messages are stored in a MySQL relational database for reliable data management.

Technologies Used

Frontend

HTML

CSS

Backend

PHP

Database

MySQL

Server Environment

XAMPP (Apache + MySQL)

Concepts Used

DBMS (Relational Database Design)

Session Management

Client–Server Architecture

Installation & Setup
1. Environment Setup

Before running the project, install the required local server environment.

Install XAMPP

Download and install XAMPP, which includes:

Apache (Web Server)

MySQL (Database Server)

After installation:

Open XAMPP Control Panel

Start Apache

Start MySQL

2. Project Folder Setup

Place the project folder inside the htdocs directory.

Example:

C:\xampp\htdocs\texto

All project files such as PHP, HTML, CSS, and configuration files should be placed in this folder.

Database Setup

Open phpMyAdmin

http://localhost/phpmyadmin

Create a new database:

texto_db

Create the required tables.

Users Table
CREATE TABLE users (
user_id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) NOT NULL,
phone VARCHAR(15) NOT NULL,
password VARCHAR(255) NOT NULL
);
Messages Table
CREATE TABLE messages (
message_id INT AUTO_INCREMENT PRIMARY KEY,
sender_id INT,
receiver_id INT,
message_text TEXT,
sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
is_read INT DEFAULT 0,
FOREIGN KEY (sender_id) REFERENCES users(user_id),
FOREIGN KEY (receiver_id) REFERENCES users(user_id)
);
Execution Flow

Below is the typical workflow when a user interacts with the TEXTO application.

Step 1: Access the Application

Open your browser and go to:

http://localhost/texto

The login page will appear.

Step 2: User Registration & Login

Users can create a new account or log in with existing credentials.

When a user logs in:

The PHP script receives the input credentials.

It checks the database for matching user records.

If valid → user is redirected to the chat interface.

If invalid → an error message is displayed.

Example login verification:

$query = "SELECT * FROM users WHERE phone='$phone' AND password='$password'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
header("Location: index.php");
}else{
echo "Invalid login credentials";
}
Step 3: Contact List Display

After login:

The system retrieves all users from the database.

Displays them as a contact list in the left panel.

Users can click a contact to start chatting.

Step 4: Sending Messages

When a user sends a message:

The message is submitted through a form.

PHP processes the request.

The message is inserted into the messages table.

Example:

INSERT INTO messages(sender_id, receiver_id, message_text)
VALUES(1,2,'Hello!');
Step 5: Displaying Chat Messages

The application fetches messages from the database and displays them in the chat window.

Messages are organized based on:

Sender ID

Receiver ID

Timestamp

Example query:

SELECT * FROM messages
WHERE (sender_id=$current_user AND receiver_id=$receiver)
OR (sender_id=$receiver AND receiver_id=$current_user)
ORDER BY sent_at;
Step 6: Unread Message Notification

The system counts unread messages and displays a notification badge beside the contact name.

Example:

SELECT COUNT(*) FROM messages
WHERE sender_id=2
AND receiver_id=1
AND is_read=0;

When the user opens the chat, the messages are automatically marked as read.

Step 7: Logout

When a user clicks the logout button:

session_start();
session_destroy();
header("Location: login.php");

The user session is destroyed and the user is redirected to the login page.

Future Enhancements

The TEXTO application can be expanded with additional advanced features:

Real-time Messaging using AJAX or WebSockets.

Media Sharing for images, videos, and documents.

Voice and Video Calling functionality.

Typing Indicators showing when a user is typing.

Online / Offline Status for users.

Push Notifications for new messages.

Mobile Application for Android and iOS devices.

Conclusion

The TEXTO Web Messaging Application demonstrates how a complete messaging platform can be developed using core web technologies. The project integrates frontend design, backend programming, and relational database management to create a functional communication system.

Through features such as user authentication, contact management, messaging functionality, unread message notifications, and session handling, the application provides a practical example of how modern chat systems operate.

The project serves as a strong foundation for understanding database-driven web applications and messaging system architecture, and it can be further enhanced with advanced features such as real-time communication and multimedia support.
