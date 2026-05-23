# Click Tracking System Documentation

## Overview

The click tracking system is designed to record user interactions with courses, course timeslots, vendors, and filter options for marketing analytics purposes. This system provides valuable insights into user behavior and helps optimize the platform's marketing strategies.

## Features

### 1. Comprehensive Click Tracking
- **Course Clicks**: Track clicks on course cards, titles, images, and prices
- **Timeslot Clicks**: Monitor interactions with course scheduling information
- **Vendor Clicks**: Record clicks on vendor information and profiles
- **Filter Clicks**: Track filter usage and search behavior

### 2. Analytics Dashboard
- Real-time click statistics
- Popular courses, timeslots, vendors, and filters
- User engagement metrics
- Time-based analytics (7, 30, 90 days)

### 3. Marketing Insights
- User behavior patterns
- Content popularity analysis
- Filter usage trends
- Vendor performance metrics

## System Architecture

### Database Schema

The system uses a `click_trackings` table with the following structure:

```sql
CREATE TABLE click_trackings (
    id BIGINT PRIMARY KEY,
    event_type VARCHAR(255),           -- 'course_click', 'timeslot_click', 'vendor_click', 'filter_click'
    element_type VARCHAR(255),        -- 'course_card', 'course_title', 'timeslot', 'vendor_name', etc.
    element_id VARCHAR(255),          -- ID of the clicked element
    element_name VARCHAR(255),        -- Human-readable name
    page_url VARCHAR(255),            -- URL where click occurred
    referrer_url VARCHAR(255),        -- Previous page URL
    user_agent TEXT,                  -- Browser information
    ip_address VARCHAR(45),           -- User's IP address
    session_id VARCHAR(255),         -- Session identifier
    user_id BIGINT,                  -- User ID (if logged in)
    metadata JSON,                   -- Additional data
    clicked_at TIMESTAMP,            -- When the click occurred
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Components

#### 1. ClickTracking Model (`app/Models/ClickTracking.php`)
- Handles database operations
- Provides query scopes for analytics
- Includes statistical methods

#### 2. ClickTrackingService (`app/Services/ClickTrackingService.php`)
- Business logic for recording clicks
- Analytics data processing
- Popular content identification

#### 3. API Controller (`app/Http/Controllers/Api/ClickTrackingController.php`)
- RESTful API endpoints
- Request validation
- Error handling

#### 4. JavaScript Tracker (`public/js/click-tracking.js`)
- Client-side click detection
- Automatic event tracking
- Session management

#### 5. Admin Dashboard (`app/Http/Controllers/Admin/AnalyticsController.php`)
- Analytics visualization
- Report generation
- Data export capabilities

## API Endpoints

### Public Endpoints (No Authentication Required)

#### Record Course Click
```
POST /api/click-tracking/course
Content-Type: application/json

{
    "course_id": 123,
    "element_type": "course_card",
    "element_name": "Course Title",
    "metadata": {
        "position": {...},
        "viewport": {...}
    }
}
```

#### Record Timeslot Click
```
POST /api/click-tracking/timeslot
Content-Type: application/json

{
    "timeslot_id": 456,
    "course_id": 123,
    "metadata": {
        "day_of_week": 1,
        "age_group": "6-8"
    }
}
```

#### Record Vendor Click
```
POST /api/click-tracking/vendor
Content-Type: application/json

{
    "vendor_id": 789,
    "element_type": "vendor_name",
    "metadata": {
        "vendor_name": "Vendor Name"
    }
}
```

#### Record Filter Click
```
POST /api/click-tracking/filter
Content-Type: application/json

{
    "filter_type": "category",
    "filter_value": "art",
    "metadata": {
        "all_filters": {...}
    }
}
```

### Protected Endpoints (Authentication Required)

#### Get Dashboard Data
```
GET /api/analytics/dashboard?days=30
Authorization: Bearer {token}
```

#### Get Popular Courses
```
GET /api/analytics/popular-courses?days=30&limit=20
Authorization: Bearer {token}
```

## Frontend Integration

### HTML Data Attributes

The system uses specific data attributes to identify trackable elements:

```html
<!-- Course Card -->
<div class="course-card" data-course-id="123">
    <h3 class="course-title">
        <a href="/courses/slug" data-course-id="123">Course Title</a>
    </h3>
    <div class="course-price" data-price="99.99">$99.99</div>
</div>

<!-- Timeslot -->
<div class="timeslot" 
     data-timeslot-id="456" 
     data-course-id="123" 
     data-day-of-week="1" 
     data-age-group="6-8">
    09:00 - 10:00
</div>

<!-- Vendor -->
<h3 class="vendor-name" data-vendor-id="789">Vendor Name</h3>

<!-- Filter -->
<select data-filter-type="category">
    <option value="art">Art</option>
</select>
```

### JavaScript Integration

The click tracking script automatically initializes and tracks:

1. **Course Interactions**: Clicks on course cards, titles, images, prices
2. **Timeslot Interactions**: Clicks on scheduling information
3. **Vendor Interactions**: Clicks on vendor names and information
4. **Filter Interactions**: Filter selections and form submissions

## Analytics Dashboard

### Access
Navigate to `/admin/analytics` to view the analytics dashboard.

### Features
- **Overview Cards**: Total clicks, unique users, sessions, click rate
- **Click Type Breakdown**: Distribution of different click types
- **Top Performers**: Most popular courses and vendors
- **Quick Actions**: Links to detailed analytics pages

### Time Periods
- Last 7 days
- Last 30 days
- Last 90 days

## Marketing Use Cases

### 1. Content Optimization
- Identify most popular courses for promotion
- Understand user preferences
- Optimize course listings

### 2. Vendor Performance
- Track vendor engagement
- Identify top-performing vendors
- Vendor marketing insights

### 3. User Experience
- Analyze filter usage patterns
- Optimize search functionality
- Improve navigation

### 4. Marketing Campaigns
- Target popular content
- Personalize recommendations
- A/B testing insights

## Testing

### Test Page
A test page is available at `/js/click-tracking-test.html` to verify the tracking system.

### Manual Testing
1. Open the test page
2. Click on different elements
3. Check the console output for tracking events
4. Verify API calls in network tab

## Configuration

### Environment Variables
No additional environment variables are required. The system uses existing Laravel configuration.

### Database
Run the migration to create the tracking table:
```bash
php artisan migrate
```

## Security Considerations

### Data Privacy
- IP addresses are stored for analytics purposes
- User sessions are tracked for engagement metrics
- No sensitive personal data is collected

### Rate Limiting
Consider implementing rate limiting for API endpoints to prevent abuse.

### Data Retention
Implement data retention policies to manage storage requirements.

## Performance

### Database Indexes
The system includes optimized indexes for:
- Event type and timestamp queries
- Element type and ID lookups
- User and session-based queries

### Caching
Consider implementing caching for frequently accessed analytics data.

## Troubleshooting

### Common Issues

1. **Tracking Not Working**
   - Check if the JavaScript file is loaded
   - Verify data attributes are present
   - Check browser console for errors

2. **API Errors**
   - Verify CSRF token is included
   - Check API endpoint URLs
   - Ensure proper request format

3. **Database Issues**
   - Verify migration has been run
   - Check database permissions
   - Review error logs

### Debug Mode
Enable debug mode by checking browser console for detailed tracking information.

## Future Enhancements

### Planned Features
1. Real-time analytics dashboard
2. Email notifications for significant events
3. Advanced filtering and segmentation
4. Export capabilities for external analysis
5. Integration with marketing tools

### Performance Improvements
1. Background job processing for high-volume tracking
2. Data aggregation for faster queries
3. Caching layer for analytics data
4. Database partitioning for large datasets

## Support

For technical support or questions about the click tracking system, please refer to the development team or create an issue in the project repository.
