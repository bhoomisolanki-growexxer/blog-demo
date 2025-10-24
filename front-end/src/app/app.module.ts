import { BrowserModule } from '@angular/platform-browser';
import { NgModule } from '@angular/core';
import { AppRoutingModule } from './app-routing.module';
import { AppComponent } from './app.component';
import { LoginComponent } from './auth/login/login.component';
import { RegisterComponent } from './auth/register/register.component';
import { BrowserAnimationsModule } from '@angular/platform-browser/animations';
import { FormlyModule } from '@ngx-formly/core';
import { FormlyMaterialModule } from '@ngx-formly/material'; 
import { MatCardModule } from '@angular/material/card';
import { MatButtonModule } from '@angular/material/button';
import { MatInputModule } from '@angular/material/input';
import { ReactiveFormsModule, FormsModule } from '@angular/forms';
import { Validators } from '@angular/forms';
import { HttpClientModule } from '@angular/common/http';
import { RouterModule } from '@angular/router';
import { CategoryFormComponent } from './admin/categories/category-form/category-form.component';
import { CategoryListComponent } from './admin/categories/category-list/category-list.component';
import { PostFormComponent } from './admin/posts/post-form/post-form.component';
import { PostListComponent } from './admin/posts/post-list/post-list.component';
import { PostListComponent as WebsitePostListComponent } from './website/post-list/post-list.component';
import { PostDetailComponent } from './website/post-detail/post-detail.component';
import { MessageDisplayComponent } from './shared/message-display/message-display.component';
import { AdminLayoutComponent } from './admin/admin-layout/admin-layout.component';

@NgModule({
  declarations: [
    AppComponent,
    LoginComponent,
    RegisterComponent,
    CategoryFormComponent,
    CategoryListComponent,
    PostFormComponent,
    PostListComponent,
    WebsitePostListComponent,
    PostDetailComponent,
    MessageDisplayComponent,
    AdminLayoutComponent
  ],
  imports: [
    BrowserModule,
    AppRoutingModule,
    BrowserAnimationsModule,
    FormlyModule.forChild(),
    FormlyMaterialModule,
    MatCardModule,
    MatButtonModule,
    MatInputModule,
    ReactiveFormsModule,
    FormsModule,
    HttpClientModule,
    FormlyModule.forRoot({
      validationMessages: [
        { name: 'required', message: 'This field is required' },
      ],
       validators: [
        { name: 'email', validation: Validators.email },
      ],
    })
  ],
  providers: [],
  bootstrap: [AppComponent]
})
export class AppModule { }
