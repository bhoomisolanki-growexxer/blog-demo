import { Component, OnInit } from '@angular/core';
import { FormGroup } from '@angular/forms';
import { FormlyFieldConfig } from '@ngx-formly/core';
import { ActivatedRoute, Router } from '@angular/router';
import { AdminService } from '../../admin.service';
import { MessageService } from '../../../message.service';

@Component({
  selector: 'app-post-form',
  templateUrl: './post-form.component.html',
  styleUrls: ['./post-form.component.scss']
})
export class PostFormComponent implements OnInit {
  form = new FormGroup({});
  model: any = { 
    status: 'draft',
    user_id: 1 // Default user ID - you might want to get this from auth service
  };
  categories: any[] = [];
  fields: FormlyFieldConfig[] = [];
  isEditMode = false;
  postId: number | null = null;
  loading = false;

  constructor(
    private adminService: AdminService,
    private route: ActivatedRoute,
    private router: Router,
    private messageService: MessageService
  ) {}

  ngOnInit(): void {
    // Check if we're in edit mode
    this.postId = this.route.snapshot.paramMap.get('id') ? 
      +this.route.snapshot.paramMap.get('id')! : null;
    
    if (this.postId) {
      this.isEditMode = true;
    }

    // Load categories first
    this.loadCategories();
  }

  loadCategories(): void {
    this.adminService.getCategories().subscribe({
      next: (response) => {
        this.categories = response.data.data || response.data;
        this.buildFields();
        
        // If edit mode, load the post after categories are loaded
        if (this.isEditMode && this.postId) {
          this.loadPost();
        }
      },
      error: (error) => {
        console.error('Error loading categories:', error);
        this.messageService.error('Error', 'Failed to load categories');
      }
    });
  }

  loadPost(): void {
    if (!this.postId) return;
    
    this.loading = true;
    this.adminService.getPost(this.postId).subscribe({
      next: (response) => {
        this.model = response.data;
        this.loading = false;
      },
      error: (error) => {
        console.error('Error loading post:', error);
        this.messageService.error('Error', 'Failed to load post');
        this.loading = false;
        this.router.navigate(['/admin/posts']);
      }
    });
  }

  buildFields(): void {
    this.fields = [
      { 
        key: 'title', 
        type: 'input', 
        templateOptions: { 
          label: 'Title', 
          required: true,
          placeholder: 'Enter post title'
        } 
      },
      { 
        key: 'slug', 
        type: 'input', 
        templateOptions: { 
          label: 'Slug', 
          required: true,
          placeholder: 'Enter URL slug'
        } 
      },
      { 
        key: 'content', 
        type: 'textarea', 
        templateOptions: { 
          label: 'Content', 
          rows: 8,
          placeholder: 'Write your post content here...'
        } 
      },
      {
        key: 'category_id',
        type: 'select',
        templateOptions: {
          label: 'Category',
          placeholder: 'Select a category',
          options: this.categories.map((c) => ({ label: c.name, value: c.id })),
        },
      },
      {
        key: 'status',
        type: 'select',
        templateOptions: {
          label: 'Status',
          options: [
            { label: 'Draft', value: 'draft' },
            { label: 'Published', value: 'published' },
            { label: 'Archived', value: 'archived' },
          ],
        },
      },
      { 
        key: 'featured_image', 
        type: 'input', 
        templateOptions: { 
          label: 'Featured Image URL',
          placeholder: 'https://example.com/image.jpg'
        } 
      },
      { 
        key: 'published_at', 
        type: 'input', 
        templateOptions: { 
          type: 'datetime-local', 
          label: 'Publish Date' 
        } 
      },
    ];
  }

  submit(): void {
    if (this.form.valid && !this.loading) {
      this.loading = true;
      
      const operation = this.isEditMode ? 
        this.adminService.updatePost(this.postId!, this.model) :
        this.adminService.savePost(this.model);
      
      operation.subscribe({
        next: (response) => {
          this.loading = false;
          const action = this.isEditMode ? 'updated' : 'created';
          this.messageService.success('Success', `Post ${action} successfully`);
          this.router.navigate(['/admin/posts']);
        },
        error: (error) => {
          console.error('Error saving post:', error);
          this.messageService.error('Error', 'Failed to save post');
          this.loading = false;
        }
      });
    }
  }

  cancel(): void {
    this.router.navigate(['/admin/posts']);
  }
}