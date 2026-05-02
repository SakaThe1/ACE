// Authentication System
class AuthSystem {
  constructor() {
    this.users = this.loadUsers();
    this.currentUser = this.loadCurrentUser();
  }

  // Load users from localStorage
  loadUsers() {
    const users = localStorage.getItem('users');
    return users ? JSON.parse(users) : {};
  }

  // Load current logged-in user
  loadCurrentUser() {
    return localStorage.getItem('currentUser');
  }

  // Save users to localStorage
  saveUsers() {
    localStorage.setItem('users', JSON.stringify(this.users));
  }

  // Save current user
  saveCurrentUser(username) {
    localStorage.setItem('currentUser', username);
    this.currentUser = username;
  }

  // Sign up new user
  signup(username, email, password, confirmPassword) {
    // Validation
    if (!username || !email || !password || !confirmPassword) {
      return { success: false, message: 'All fields are required' };
    }

    if (username.length < 3) {
      return { success: false, message: 'Username must be at least 3 characters' };
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      return { success: false, message: 'Invalid email format' };
    }

    if (password.length < 6) {
      return { success: false, message: 'Password must be at least 6 characters' };
    }

    if (password !== confirmPassword) {
      return { success: false, message: 'Passwords do not match' };
    }

    if (this.users[username]) {
      return { success: false, message: 'Username already exists' };
    }

    // Store user (in real app, this would go to backend)
    this.users[username] = {
      username: username,
      email: email,
      password: password, // Note: Never store plain passwords in production!
      createdAt: new Date().toISOString()
    };

    this.saveUsers();
    return { success: true, message: 'Sign up successful! Please login.' };
  }

  // Login user
  login(username, password) {
    if (!username || !password) {
      return { success: false, message: 'Username and password are required' };
    }

    const user = this.users[username];
    if (!user || user.password !== password) {
      return { success: false, message: 'Invalid username or password' };
    }

    this.saveCurrentUser(username);
    return { success: true, message: 'Login successful!' };
  }

  // Logout
  logout() {
    localStorage.removeItem('currentUser');
    this.currentUser = null;
  }

  // Check if user is logged in
  isLoggedIn() {
    return this.currentUser !== null;
  }

  // Get current user
  getCurrentUser() {
    return this.currentUser;
  }
}

// Initialize auth system
const auth = new AuthSystem();

// Redirect to login if not authenticated (for protected pages)
function requireLogin() {
  if (!auth.isLoggedIn()) {
    window.location.href = 'login.html';
  }
}

// Add logout functionality to pages
function setupLogout() {
  const logoutBtn = document.getElementById('logout-btn');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', function(e) {
      e.preventDefault();
      auth.logout();
      window.location.href = 'login.html';
    });
  }
}

// Update user display
function updateUserDisplay() {
  const userDisplay = document.getElementById('user-display');
  if (userDisplay && auth.isLoggedIn()) {
    userDisplay.textContent = 'Welcome, ' + auth.getCurrentUser();
  }
}

// Run on document load
document.addEventListener('DOMContentLoaded', function() {
  setupLogout();
  updateUserDisplay();
});
