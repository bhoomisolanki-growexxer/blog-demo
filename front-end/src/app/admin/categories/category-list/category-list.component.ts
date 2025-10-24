import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { AdminService } from '../../admin.service';
import { MessageService } from '../../../message.service';

@Component({
  selector: 'app-category-list',
  templateUrl: './category-list.component.html',
  styleUrls: ['./category-list.component.scss']
})
export class CategoryListComponent implements OnInit {
  categories: any[] = [];
  loading = false;
  deletingId: number | null = null;

  constructor(
    private adminService: AdminService,
    private router: Router,
    private messageService: MessageService
  ) {}

  ngOnInit(): void {
    this.load();
  }

  load(): void {
    this.loading = true;
    this.adminService.getCategories().subscribe({
      next: (response) => {
        this.categories = response.data.data || response.data;
        this.loading = false;
      },
      error: (error) => {
        console.error('Error loading categories:', error);
        this.messageService.error('Error', 'Failed to load categories');
        this.loading = false;
      }
    });
  }

  edit(id: number): void {
    this.router.navigate(['/admin/categories/edit', id]);
  }

  create(): void {
    this.router.navigate(['/admin/categories/create']);
  }

  delete(id: number): void {
    if (!confirm('Are you sure you want to delete this category?')) {
      return;
    }

    this.deletingId = id;
    this.adminService.deleteCategory(id).subscribe({
      next: () => {
        this.deletingId = null;
        this.messageService.success('Success', 'Category deleted successfully');
        this.load();
      },
      error: (error) => {
        console.error('Error deleting category:', error);
        this.messageService.error('Error', 'Failed to delete category');
        this.deletingId = null;
      }
    });
  }

  isDeleting(id: number): boolean {
    return this.deletingId === id;
  }
}

