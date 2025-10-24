import { Component, OnInit } from '@angular/core';
import { FormGroup } from '@angular/forms';
import { FormlyFieldConfig } from '@ngx-formly/core';
import { ActivatedRoute, Router } from '@angular/router';
import { AdminService } from '../../admin.service';
import { MessageService } from '../../../message.service';

@Component({
  selector: 'app-category-form',
  templateUrl: './category-form.component.html',
  styleUrls: ['./category-form.component.scss']
})
export class CategoryFormComponent implements OnInit {
  form = new FormGroup({});
  model: any = {};
  isEditMode = false;
  categoryId: number | null = null;
  loading = false;
  
  fields: FormlyFieldConfig[] = [
    { 
      key: 'name', 
      type: 'input', 
      templateOptions: { 
        label: 'Name', 
        required: true,
        placeholder: 'Enter category name'
      } 
    },
    { 
      key: 'slug', 
      type: 'input', 
      templateOptions: { 
        label: 'Slug', 
        required: true,
        placeholder: 'Enter URL slug (e.g., technology)'
      } 
    },
  ];

  constructor(
    private adminService: AdminService,
    private route: ActivatedRoute,
    private router: Router,
    private messageService: MessageService
  ) {}

  ngOnInit(): void {
    // Check if we're in edit mode
    this.categoryId = this.route.snapshot.paramMap.get('id') ? 
      +this.route.snapshot.paramMap.get('id')! : null;
    
    if (this.categoryId) {
      this.isEditMode = true;
      this.loadCategory();
    }
  }

  loadCategory(): void {
    if (!this.categoryId) return;
    
    this.loading = true;
    this.adminService.getCategory(this.categoryId).subscribe({
      next: (response) => {
        this.model = response.data;
        this.loading = false;
      },
      error: (error) => {
        console.error('Error loading category:', error);
        this.messageService.error('Error', 'Failed to load category');
        this.loading = false;
        this.router.navigate(['/admin/categories']);
      }
    });
  }

  submit(): void {
    if (this.form.valid && !this.loading) {
      this.loading = true;
      
      const operation = this.isEditMode ? 
        this.adminService.updateCategory(this.categoryId!, this.model) :
        this.adminService.saveCategory(this.model);
      
      operation.subscribe({
        next: (response) => {
          this.loading = false;
          const action = this.isEditMode ? 'updated' : 'created';
          this.messageService.success('Success', `Category ${action} successfully`);
          this.router.navigate(['/admin/categories']);
        },
        error: (error) => {
          console.error('Error saving category:', error);
          this.messageService.error('Error', 'Failed to save category');
          this.loading = false;
        }
      });
    }
  }

  cancel(): void {
    this.router.navigate(['/admin/categories']);
  }
}
