# Academic Portal

A comprehensive academic management system built with PHP, JavaScript, and MySQL. Features a modern liquid glass UI design with dark/light theme support.

## Features

### 🔐 Authentication System
- User registration and login
- Floating label input fields with liquid glass effect
- Form validation and error handling

### 🎨 Modern UI/UX
- Material Design 3 color scheme
- Dark/light theme toggle with localStorage persistence
- Liquid glass morphism effects
- Responsive design for all screen sizes
- Smooth animations and transitions

### 📚 Curriculum Management
- Department management (CRUD operations)
- Semester organization by departments
- Course management with duration and color coding
- Modal-based interface for easy management

### 📅 Batch Calendar System
- Create batches with automatic schedule generation
- Monday-Friday scheduling (weekends excluded)
- Unified calendar view showing all batches
- Month navigation with arrow controls
- Multi-batch display with unique color coding
- Interactive course details on click

### 🗄️ Database Structure
- Users table for authentication
- Departments and semesters with relationships
- Courses with duration and color properties
- Batches with automatic schedule generation
- Proper foreign key constraints and cascading deletes

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/voltRebel/Academic-Portal.git
   cd Academic-Portal
   ```

2. **Set up the database**
   - Create a MySQL database
   - Update database credentials in `include/dbconnect.php`
   - Run `database/create_tables.php` to create the required tables

3. **Configure web server**
   - Place files in your web server directory (e.g., `htdocs` for XAMPP)
   - Ensure PHP and MySQL are running
   - Access the application via your web server

## File Structure

```
Academic-Portal/
├── Controllers/
│   ├── batchController.php      # Batch management logic
│   ├── curriculumController.php # Curriculum CRUD operations
│   ├── loginController.php      # User authentication
│   └── signupController.php     # User registration
├── database/
│   └── create_tables.php        # Database schema
├── include/
│   └── dbconnect.php           # Database connection
├── js/
│   ├── batch-calendar.js       # Calendar functionality
│   ├── curriculum-modal.js     # Curriculum management
│   └── curriculum.js           # Additional curriculum features
├── calender.php                # Main calendar page
├── dashboard.php               # Dashboard page
├── focus.php                   # Focus/productivity page
├── index.php                   # Login page
├── schedule.php                # Course schedule page
├── signup.php                  # Registration page
└── manage_curriculum.php       # Curriculum management page
```

## Key Features Explained

### Batch Calendar System
- **Automatic Scheduling**: When creating a batch, the system automatically generates schedules for all courses in the selected semester
- **Monday-Friday Logic**: Courses run only on weekdays, with automatic weekend skipping
- **Sequential Courses**: Each course starts on Monday and ends on Friday, with the next course starting the following Monday
- **Visual Calendar**: Unified calendar view showing all batches with color-coded course blocks

### Theme System
- **Persistent Themes**: Theme preference saved in localStorage
- **Comprehensive Coverage**: Dark mode affects all UI elements including modals, tables, and forms
- **Smooth Transitions**: All theme changes include smooth CSS transitions

### Curriculum Management
- **Hierarchical Structure**: Departments → Semesters → Courses
- **Modal Interface**: All CRUD operations performed in modals for better UX
- **Real-time Updates**: Changes reflect immediately without page refresh
- **Data Validation**: Comprehensive validation on both client and server side

## Technologies Used

- **Backend**: PHP 7.4+, MySQL
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Styling**: Tailwind CSS, Custom CSS for liquid glass effects
- **Icons**: Material Symbols
- **Notifications**: SweetAlert2
- **Database**: MySQL with PDO

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/new-feature`)
3. Commit your changes (`git commit -am 'Add new feature'`)
4. Push to the branch (`git push origin feature/new-feature`)
5. Create a Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Author

**Roach Solutions**
- GitHub: [@voltRebel](https://github.com/voltRebel)

## Acknowledgments

- Material Design 3 for color scheme inspiration
- Tailwind CSS for utility-first styling
- SweetAlert2 for beautiful notifications