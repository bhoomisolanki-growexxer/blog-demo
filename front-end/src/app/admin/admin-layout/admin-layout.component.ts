import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { AuthService } from '../../auth/auth.service';

@Component({
  selector: 'app-admin-layout',
  templateUrl: './admin-layout.component.html',
  styleUrls: ['./admin-layout.component.scss']
})
export class AdminLayoutComponent implements OnInit {
  sidebarOpen = false;
  currentUser: any = null;

  constructor(
    private router: Router,
    private authService: AuthService
  ) { }

  ngOnInit(): void {
    debugger
    // Check if user is logged in
    if (!this.authService.isLoggedIn()) {
      this.router.navigate(['/login']);
      return;
    }

    // Get current user info (you might want to store this in a service)
    this.currentUser = {
      name: 'Admin User',
      email: 'admin@blog.com'
    };
  }

  toggleSidebar(): void {
    this.sidebarOpen = !this.sidebarOpen;
  }

  logout(): void {
    this.authService.logout().subscribe({
      next: () => {
        localStorage.removeItem('auth_token');
        this.router.navigate(['/login']);
      },
      error: (error) => {
        console.error('Logout error:', error);
        // Still redirect even if logout fails
        localStorage.removeItem('auth_token');
        this.router.navigate(['/login']);
      }
    });
  }

  navigateTo(route: string): void {
    this.router.navigate([route]);
    this.sidebarOpen = false; // Close sidebar on mobile after navigation
  }

  isActiveRoute(route: string): boolean {
    return this.router.url.includes(route);
  }
}
