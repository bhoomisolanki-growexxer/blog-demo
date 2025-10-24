import { Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { ApiService } from '../api.service';

@Injectable({ providedIn: 'root' })
export class AdminService {
  
  constructor(private apiService: ApiService) {}

  // === Categories ===
  
  getCategories(): Observable<any> {
    return this.apiService.getAll('categories');
  }

  getCategory(id: number): Observable<any> {
    return this.apiService.getById('categories', id);
  }

  saveCategory(data: any): Observable<any> {
    return this.apiService.create('categories', data);
  }

  updateCategory(id: number, data: any): Observable<any> {
    return this.apiService.update('categories', id, data);
  }

  deleteCategory(id: number): Observable<any> {
    return this.apiService.deleteItem('categories', id);
  }

  // === Posts ===

  getPosts(): Observable<any> {
    return this.apiService.getAll('posts');
  }

  getPost(id: number): Observable<any> {
    return this.apiService.getById('posts', id);
  }

  savePost(data: any): Observable<any> {
    return this.apiService.create('posts', data);
  }

  updatePost(id: number, data: any): Observable<any> {
    return this.apiService.update('posts', id, data);
  }

  deletePost(id: number): Observable<any> {
    return this.apiService.deleteItem('posts', id);
  }
}