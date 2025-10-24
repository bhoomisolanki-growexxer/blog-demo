import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class PublicService {
  private baseUrl = 'http://local.api.blog-demo.com/api/public';

  constructor(private http: HttpClient) {}

  // === Public Posts ===
  getPosts(page: number = 1, categoryId?: number): Observable<any> {
    let url = `${this.baseUrl}/posts?page=${page}`;
    if (categoryId) {
      url += `&category_id=${categoryId}`;
    }
    return this.http.get(url);
  }

  getPost(id: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/posts/${id}`);
  }

  // === Public Categories ===
  getCategories(): Observable<any> {
    return this.http.get(`${this.baseUrl}/categories`);
  }

  // === Comments ===
  getComments(postId: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/posts/${postId}/comments`);
  }

  addComment(postId: number, comment: any): Observable<any> {
    return this.http.post(`${this.baseUrl}/posts/${postId}/comments`, comment);
  }

  // === Likes ===
  likePost(postId: number): Observable<any> {
    return this.http.post(`${this.baseUrl}/posts/${postId}/like`, {});
  }

  getLikes(postId: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/posts/${postId}/likes`);
  }
}
