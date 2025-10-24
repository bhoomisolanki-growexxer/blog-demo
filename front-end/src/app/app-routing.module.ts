import { NgModule } from '@angular/core';
import { RouterModule, Routes } from '@angular/router';
import { LoginComponent } from './auth/login/login.component';
import { RegisterComponent } from './auth/register/register.component';
import { PostFormComponent } from './admin/posts/post-form/post-form.component';
import { PostListComponent } from './admin/posts/post-list/post-list.component';
import { CategoryFormComponent } from './admin/categories/category-form/category-form.component'; 
import { CategoryListComponent } from './admin/categories/category-list/category-list.component';
import { PostListComponent as WebsitePostListComponent } from './website/post-list/post-list.component';
import { PostDetailComponent } from './website/post-detail/post-detail.component';
import { AdminLayoutComponent } from './admin/admin-layout/admin-layout.component';

const routes: Routes = [
  // Public website routes
  { path: '', component: WebsitePostListComponent },
  { path: 'post/:id', component: PostDetailComponent },
  
  // Auth routes
  { path: 'login', component: LoginComponent },
  { path: 'register', component: RegisterComponent },
  
  // Admin routes with layout
  { 
    path: 'admin', 
    component: AdminLayoutComponent,
    children: [
      { path: 'posts', component: PostListComponent },
      { path: 'posts/create', component: PostFormComponent },
      { path: 'posts/edit/:id', component: PostFormComponent },
      { path: 'categories', component: CategoryListComponent },
      { path: 'categories/create', component: CategoryFormComponent },
      { path: 'categories/edit/:id', component: CategoryFormComponent },
    ]
  },
  
  // Default redirect
  { path: '**', redirectTo: '' },
];

@NgModule({
  imports: [RouterModule.forRoot(routes)],
  exports: [RouterModule]
})
export class AppRoutingModule {}
