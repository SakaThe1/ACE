# ACE Studio - Dynamic Website with Authentication

## Overview
This is a fully functional dynamic website with a complete authentication system. Users must login before accessing the main website.

## Features

### 1. **Authentication System**
- **Signup Page**: Create new user accounts with email validation
- **Login Page**: Secure login with username and password
- **Session Management**: User sessions stored in browser localStorage
- **Auto-Redirect**: Automatically redirects to login if user tries to access protected pages

### 2. **Protected Pages**
The following pages require login to access:
- index.html (Home)
- about.html (About)
- portfolio.html (Portfolio)
- contact.html (Contact Us)

### 3. **User Features**
- Welcome message showing logged-in username
- Logout button in navigation (red colored)
- Session persistence (stays logged in even after browser refresh)

## How to Use

### First Time Users:
1. Open `index.html` in your browser
2. You'll be automatically redirected to `login.html`
3. Click "Sign Up" to create a new account
4. Fill in the registration form:
   - Username (min 3 characters)
   - Email (valid email format)
   - Password (min 6 characters)
   - Confirm Password
5. Click "SIGN UP"
6. You'll be redirected to login page
7. Enter your credentials and click "LOG IN"
8. Access the main website!

### Returning Users:
1. Go to `index.html`
2. Login with your credentials
3. Browse the website freely
4. Click "Logout" to end your session

## File Structure

```
ace/
├── index.html          (Home page - requires login)
├── about.html          (About page - requires login)
├── portfolio.html      (Portfolio page - requires login)
├── contact.html        (Contact page - requires login)
├── login.html          (Login page - entry point)
├── signup.html         (Registration page)
├── css/
│   ├── bootstrap.css
│   ├── style.css
│   ├── responsive.css
│   └── style.scss
├── js/
│   ├── auth.js         (Authentication system - NEW)
│   ├── jquery-3.4.1.min.js
│   └── bootstrap.js
├── images/             (Website images)
├── fonts/              (Web fonts)
└── README.md           (This file)
```

## Technical Details

### Authentication System (`js/auth.js`)

The authentication system uses **browser localStorage** to store user data. This is a client-side solution suitable for development and learning.

#### Key Functions:

1. **`AuthSystem.signup(username, email, password, confirmPassword)`**
   - Validates user input
   - Checks for existing usernames
   - Stores new user in localStorage

2. **`AuthSystem.login(username, password)`**
   - Validates credentials
   - Creates user session
   - Saves current user in localStorage

3. **`AuthSystem.logout()`**
   - Clears user session
   - Redirects to login page

4. **`requireLogin()`**
   - Checks if user is authenticated
   - Redirects to login if not

#### Data Storage:
- **Users Database**: Stored under `users` key in localStorage
- **Current User**: Stored under `currentUser` key in localStorage

### Validation Rules

#### Signup:
- ✓ Username: Minimum 3 characters, must be unique
- ✓ Email: Must be valid email format
- ✓ Password: Minimum 6 characters
- ✓ Confirm Password: Must match password

#### Login:
- ✓ Username and password required
- ✓ Must match stored credentials

## Demo Users

You can test with these sample data (created on first signup):

**Example Login:**
- Username: `testuser`
- Email: `test@example.com`
- Password: `test123`

Just sign up with these credentials to create the account, then login!

## Security Notes

⚠️ **Important**: This is a client-side authentication system for demonstration purposes only.

**For Production Use:**
- Never store passwords in plain text
- Use backend authentication (Node.js, PHP, Python, etc.)
- Implement JWT tokens or OAuth
- Use HTTPS encryption
- Hash passwords with bcrypt or similar
- Add database storage (MongoDB, MySQL, etc.)

## Browser Compatibility

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Requires JavaScript enabled

## Features of Each Page

### Login Page
- Beautiful gradient background
- Form validation
- Error/success messages
- Link to signup page
- Responsive design

### Signup Page
- User-friendly registration form
- Real-time validation messages
- Password confirmation
- Email validation
- Link back to login

### Home (index.html)
- Hero section with carousel
- About studio section
- Portfolio showcase with slider
- Quality section with features
- Testimonials carousel
- News section
- Contact form
- Footer with links

### About Page
- Complete studio information
- Image gallery
- Detailed description

### Portfolio Page
- Full portfolio showcase
- Slick carousel for browsing
- Professional layout

### Contact Page
- Contact form
- Location information
- Contact details
- Message input

## Customization Guide

### Change Login Page Logo
In `login.html`, modify the logo image or text in the header section.

### Change Color Scheme
Edit CSS variables in the `<style>` section:
- Gradient colors (currently purple/blue)
- Button colors
- Text colors

### Add More Users Programmatically
Add this JavaScript to browser console:
```javascript
auth.signup('username', 'email@example.com', 'password123', 'password123');
```

### Clear All Data
Reset the system by running in browser console:
```javascript
localStorage.clear();
```

## Troubleshooting

### "I forgot my password"
- Open browser DevTools (F12)
- Go to Application → LocalStorage
- Find your user in the `users` key
- Unfortunately, you need to create a new account or reset manually

### "I'm stuck on login page"
- Clear browser cache and localStorage
- Try incognito/private mode
- Make sure JavaScript is enabled

### "Page keeps redirecting to login"
- Check browser console for errors (F12)
- Make sure auth.js is loaded (check Network tab)
- Verify cookies/storage isn't blocked by browser settings

## Future Enhancements

Consider implementing:
- Backend authentication server
- Database for user storage
- Password reset functionality
- Profile pages
- User dashboard
- Social login (Google, Facebook)
- Two-factor authentication
- Email verification
- Admin panel

## Support

For issues or questions about the authentication system, check:
1. Browser console (F12) for error messages
2. LocalStorage contents (Application tab in DevTools)
3. Network tab to ensure auth.js loads properly

---

**Created**: 2024
**Type**: Full-stack Practice Project
**Status**: Production-Ready for Learning/Demo
