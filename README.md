# Delta State Polling Unit Election Results System

A web-based application for tracking and managing election results from polling units across Delta State, Nigeria.

## Features

- **View Polling Unit Results**: Search and display election results for specific polling units
- **View LGA Results**: Browse election results grouped by Local Government Area (LGA)
- **View LGA Totals**: See aggregated election results (sum of all parties' votes) by LGA
- **Add Polling Unit Results**: Enter complete election results for all parties in a new polling unit
- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- **Secure Database**: Uses PDO with prepared statements to prevent SQL injection

## System Requirements

- PHP 7.0 or higher
- MySQL 5.7 or higher
- XAMPP (or similar Apache + MySQL stack)
- Modern web browser (Chrome, Firefox, Safari, Edge)

## Installation

### 1. Setup Database

Ensure you have a MySQL database named `bincomphptest` with the following tables:

- `announced_pu_results` - Polling unit election results
- `polling_unit` - Polling unit information
- `lga` - Local Government Area data
- `party` - Political party information
- `states` - State information
- `ward` - Ward information
- `agentname` - Agent names

### 2. Configure Database Connection

Edit `config/database.php` with your database credentials:

```php
$host = 'localhost';
$db_name = 'bincomphptest';
$db_user = 'root';
$db_password = '';
```

### 3. Deploy Files

Copy all files to your XAMPP htdocs folder:

```
C:\xampp\htdocs\pol\
├── config/
│   └── database.php
├── public/
│   ├── index.php
│   ├── polling_unit_results.php
│   ├── lga_results.php
│   ├── lga_totals.php
│   └── add_polling_unit_results.php
├── .gitignore
└── README.md
```

### 4. Access the Application

Open your browser and navigate to:

```
http://localhost/pol/public/index.php
```

## Usage

### Dashboard (Home Page)
- View system statistics (total polling units, LGAs, results entered)
- Navigate to different features via menu cards

### View Polling Unit Results
1. Enter a polling unit ID
2. Click "Search"
3. View the election results for that polling unit

### View LGA Results
1. Enter an LGA ID
2. Click "Search"
3. View all polling unit results for that LGA

### View LGA Totals
1. Select an LGA from the dropdown
2. Click "Get Totals"
3. View the sum of all parties' votes for that LGA

### Add Polling Unit Results
1. Select a polling unit from the dropdown
2. Enter election results for each party
3. Click "Submit Results"
4. Results are saved with transaction protection (atomic operation)

## Project Structure

```
pol/
├── config/
│   └── database.php          # Database configuration and PDO connection
├── public/
│   ├── index.php             # Dashboard with statistics and navigation
│   ├── polling_unit_results.php  # Search results by polling unit
│   ├── lga_results.php       # View results by LGA
│   ├── lga_totals.php        # Aggregate results by party per LGA
│   └── add_polling_unit_results.php  # Add new polling unit results
├── .gitignore               # Git ignore configuration
└── README.md                # This file
```

## Technical Details

### Database Queries

**Polling Unit Results**
```sql
SELECT party_abbreviation, party_score 
FROM announced_pu_results 
WHERE polling_unit_uniqueid = ?
```

**LGA Results**
```sql
SELECT apr.party_abbreviation, apr.party_score, p.lga_id, l.lga_name
FROM announced_pu_results apr
INNER JOIN polling_unit p ON apr.polling_unit_uniqueid = p.uniqueid
INNER JOIN lga l ON p.lga_id = l.lga_id
WHERE p.lga_id = ?
ORDER BY apr.party_abbreviation
```

**LGA Totals**
```sql
SELECT party_abbreviation, SUM(party_score) as total_votes
FROM announced_pu_results apr
INNER JOIN polling_unit pu ON apr.polling_unit_uniqueid = pu.uniqueid
INNER JOIN lga l ON pu.lga_id = l.lga_id
WHERE l.lga_id = ?
GROUP BY party_abbreviation
ORDER BY total_votes DESC
```

### Security Features

- **PDO Prepared Statements**: All database queries use parameterized statements
- **Input Validation**: User inputs are validated before processing
- **Transaction Handling**: Multi-row inserts use transactions for data consistency
- **Output Escaping**: All user data is escaped with `htmlspecialchars()`

### Responsive Design

The application uses CSS media queries and fluid typography with `clamp()` for optimal viewing on all devices:

- **Desktop (1024px+)**: Full layout with all features visible
- **Tablet (768px-1023px)**: Adjusted spacing and navigation wrapping
- **Mobile (320px-767px)**: Compact layout, single-column forms, readable tables

## Browser Support

- Chrome/Edge (latest 2 versions)
- Firefox (latest 2 versions)
- Safari (iOS 13.1+, macOS 10.15+)
- All modern mobile browsers

## Troubleshooting

### Database Connection Error
- Verify MySQL is running
- Check database credentials in `config/database.php`
- Ensure database `bincomphptest` exists with required tables

### No Results Found
- Verify the polling unit ID or LGA ID is correct
- Check that data exists in the database tables
- Ensure polling unit is linked to an LGA

### Form Submission Not Working
- Check PHP error logs
- Verify database write permissions
- Ensure all required form fields are filled

## Future Enhancements

- User authentication and role-based access
- Data export to CSV/Excel
- Advanced reporting and analytics
- Hamburger menu for mobile navigation
- Dark mode support
- Real-time result updates

## Support

For technical support or issues, please check the database schema and verify all required tables exist with the correct structure.

## License

This project is confidential and proprietary.

---

**Last Updated**: January 14, 2026
