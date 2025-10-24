import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders, HttpParams, HttpErrorResponse } from '@angular/common/http';
import { Observable, throwError } from 'rxjs';
import { catchError } from 'rxjs/operators';

export interface ApiResponse<T = any> {
  success: boolean;
  message: string;
  data: T;
  errors?: any;
}

export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number;
  to: number;
}

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private baseUrl = 'http://local.api.blog-demo.com/api';

  constructor(private http: HttpClient) {}

  /**
   * Get authentication headers
   */
  private getAuthHeaders(): HttpHeaders {
    const token = localStorage.getItem('auth_token') || '';
    return new HttpHeaders({
      'Authorization': `Bearer ${token}`,
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    });
  }

  /**
   * Handle HTTP errors
   */
  private handleError(error: HttpErrorResponse): Observable<never> {
    let errorMessage = 'An unknown error occurred';
    
    if (error.error instanceof ErrorEvent) {
      // Client-side error
      errorMessage = `Error: ${error.error.message}`;
    } else {
      // Server-side error
      if (error.error && error.error.message) {
        errorMessage = error.error.message;
      } else if (error.status === 0) {
        errorMessage = 'Unable to connect to server';
      } else {
        errorMessage = `Error Code: ${error.status}\nMessage: ${error.message}`;
      }
    }
    
    return throwError(errorMessage);
  }

  /**
   * Generic GET request
   */
  get<T>(endpoint: string, params?: any, requireAuth: boolean = true): Observable<ApiResponse<T>> {
    const url = `${this.baseUrl}/${endpoint}`;
    
    if (params && requireAuth) {
      return this.http.get<ApiResponse<T>>(url, {
        params: new HttpParams({ fromObject: params }),
        headers: this.getAuthHeaders()
      });
    } else if (params) {
      return this.http.get<ApiResponse<T>>(url, {
        params: new HttpParams({ fromObject: params })
      });
    } else if (requireAuth) {
      return this.http.get<ApiResponse<T>>(url, {
        headers: this.getAuthHeaders()
      });
    } else {
      return this.http.get<ApiResponse<T>>(url);
    }
  }

  /**
   * Generic POST request
   */
  post<T>(endpoint: string, data: any, requireAuth: boolean = true): Observable<ApiResponse<T>> {
    const url = `${this.baseUrl}/${endpoint}`;
    
    if (requireAuth) {
      return this.http.post<ApiResponse<T>>(url, data, {
        headers: this.getAuthHeaders()
      });
    } else {
      return this.http.post<ApiResponse<T>>(url, data);
    }
  }

  /**
   * Generic PUT request
   */
  put<T>(endpoint: string, data: any, requireAuth: boolean = true): Observable<ApiResponse<T>> {
    const url = `${this.baseUrl}/${endpoint}`;
    
    if (requireAuth) {
      return this.http.put<ApiResponse<T>>(url, data, {
        headers: this.getAuthHeaders()
      });
    } else {
      return this.http.put<ApiResponse<T>>(url, data);
    }
  }

  /**
   * Generic PATCH request
   */
  patch<T>(endpoint: string, data: any, requireAuth: boolean = true): Observable<ApiResponse<T>> {
    const url = `${this.baseUrl}/${endpoint}`;
    
    if (requireAuth) {
      return this.http.patch<ApiResponse<T>>(url, data, {
        headers: this.getAuthHeaders()
      });
    } else {
      return this.http.patch<ApiResponse<T>>(url, data);
    }
  }

  /**
   * Generic DELETE request
   */
  delete<T>(endpoint: string, requireAuth: boolean = true): Observable<ApiResponse<T>> {
    const url = `${this.baseUrl}/${endpoint}`;
    
    if (requireAuth) {
      return this.http.delete<ApiResponse<T>>(url, {
        headers: this.getAuthHeaders()
      });
    } else {
      return this.http.delete<ApiResponse<T>>(url);
    }
  }

  /**
   * Generic FETCH request (for paginated data)
   */
  fetch<T>(endpoint: string, params?: any, requireAuth: boolean = true): Observable<ApiResponse<PaginatedResponse<T>>> {
    return this.get<PaginatedResponse<T>>(endpoint, params, requireAuth);
  }

  // Specific CRUD methods for common operations

  /**
   * Get all items with pagination
   */
  getAll<T>(resource: string, page: number = 1, perPage: number = 10, filters?: any): Observable<ApiResponse<PaginatedResponse<T>>> {
    const params = {
      page: page.toString(),
      per_page: perPage.toString(),
      ...filters
    };
    return this.fetch<T>(resource, params);
  }

  /**
   * Get single item by ID
   */
  getById<T>(resource: string, id: number): Observable<ApiResponse<T>> {
    return this.get<T>(`${resource}/${id}`);
  }

  /**
   * Create new item
   */
  create<T>(resource: string, data: any): Observable<ApiResponse<T>> {
    return this.post<T>(resource, data);
  }

  /**
   * Update existing item
   */
  update<T>(resource: string, id: number, data: any): Observable<ApiResponse<T>> {
    return this.put<T>(`${resource}/${id}`, data);
  }

  /**
   * Delete item
   */
  deleteItem<T>(resource: string, id: number): Observable<ApiResponse<T>> {
    return this.delete<T>(`${resource}/${id}`);
  }

  // Public API methods (no authentication required)

  /**
   * Get public posts
   */
  getPublicPosts(page: number = 1, categoryId?: number): Observable<ApiResponse<PaginatedResponse<any>>> {
    const params: any = { page: page.toString() };
    if (categoryId) {
      params.category_id = categoryId.toString();
    }
    return this.get<PaginatedResponse<any>>('public/posts', params, false);
  }

  /**
   * Get public post by ID
   */
  getPublicPost(id: number): Observable<ApiResponse<any>> {
    return this.get<any>(`public/posts/${id}`, undefined, false);
  }

  /**
   * Get public categories
   */
  getPublicCategories(): Observable<ApiResponse<any[]>> {
    return this.get<any[]>('public/categories', undefined, false);
  }

  /**
   * Submit comment
   */
  submitComment(postId: number, comment: any): Observable<ApiResponse<any>> {
    return this.post<any>(`public/posts/${postId}/comments`, comment, false);
  }

  /**
   * Like post
   */
  likePost(postId: number): Observable<ApiResponse<any>> {
    return this.post<any>(`public/posts/${postId}/like`, {}, false);
  }

  /**
   * Get comments for post
   */
  getComments(postId: number): Observable<ApiResponse<any[]>> {
    return this.get<any[]>(`public/posts/${postId}/comments`, undefined, false);
  }
}
