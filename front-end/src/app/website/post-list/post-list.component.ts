import { Component, OnInit } from '@angular/core';
import { PublicService } from '../../public.service';

@Component({
  selector: 'app-post-list',
  templateUrl: './post-list.component.html',
  styleUrls: ['./post-list.component.scss']
})
export class PostListComponent implements OnInit {
  posts: any[] = [];
  categories: any[] = [];
  selectedCategory: number | null = null;
  currentPage = 1;
  totalPages = 1;
  loading = false;

  constructor(private publicService: PublicService) { }

  ngOnInit(): void {
    this.loadPosts();
    this.loadCategories();
  }

  loadPosts(): void {
    this.loading = true;
    this.publicService.getPosts(this.currentPage, this.selectedCategory || undefined)
      .subscribe({
        next: (response) => {
          this.posts = response.data.data;
          this.currentPage = response.data.current_page;
          this.totalPages = response.data.last_page;
          this.loading = false;
        },
        error: (error) => {
          console.error('Error loading posts:', error);
          this.loading = false;
        }
      });
  }

  loadCategories(): void {
    this.publicService.getCategories()
      .subscribe({
        next: (response) => {
          this.categories = response.data;
        },
        error: (error) => {
          console.error('Error loading categories:', error);
        }
      });
  }

  onCategoryChange(): void {
    this.currentPage = 1;
    this.loadPosts();
  }

  onPageChange(page: number): void {
    this.currentPage = page;
    this.loadPosts();
  }

  formatDate(dateString: string): string {
    return new Date(dateString).toLocaleDateString();
  }
}
