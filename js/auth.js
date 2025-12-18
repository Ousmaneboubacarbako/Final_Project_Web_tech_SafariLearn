// Authentication Module
const Auth = {
    // Check if user is logged in
    async checkSession() {
        try {
            const response = await fetch('../php/check_session.php');
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Session check failed:', error);
            return { loggedIn: false };
        }
    },

    // Logout user
    async logout() {
        try {
            const response = await fetch('../php/logout.php');
            const data = await response.json();
            if (data.success) {
                window.location.href = 'Index.html';
            }
        } catch (error) {
            console.error('Logout failed:', error);
        }
    },

    // Protect page - redirect if not logged in
    async protectPage() {
        const session = await this.checkSession();
        if (!session.loggedIn) {
            Swal.fire({
                icon: 'warning',
                title: 'Authentication Required',
                text: 'Please login to access this page.',
                confirmButtonColor: '#2a6b44',
                confirmButtonText: 'Go to Login'
            }).then(() => {
                window.location.href = 'login.html';
            });
        }
        return session;
    },

    // Update navigation based on login status
    async updateNavigation() {
        const session = await this.checkSession();
        const authButtons = document.querySelector('.auth-buttons');

        if (authButtons) {
            if (session.loggedIn) {
                // Show username and logout button
                authButtons.innerHTML = `
                    <a href="profile.html">
                        <i class="fas fa-user-circle"></i> ${session.username}
                    </a>
                    <button class="btn btn-outline" id="logoutBtn">Log Out</button>
                `;

                // Add logout handler
                document.getElementById('logoutBtn').addEventListener('click', () => {
                    this.logout();
                });
            }
        }
    }
};

// Initialize auth on page load
document.addEventListener('DOMContentLoaded', () => {
    Auth.updateNavigation();
});
