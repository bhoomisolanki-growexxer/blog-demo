// src/app/auth/login/login.component.ts

import { Component } from '@angular/core';
import { FormGroup } from '@angular/forms';
import { FormlyFieldConfig } from '@ngx-formly/core';
import { AuthService } from '../auth.service';

@Component({
  selector: 'app-login',
  templateUrl: './login.component.html',
  styleUrls: ['./login.component.scss']
})
export class LoginComponent {
  form = new FormGroup({});
  model = {}; 
  
  constructor(private authService: AuthService) { }

  fields: FormlyFieldConfig[] = [
    {
      key: 'email',
      type: 'input',
      templateOptions: {
        label: 'Email Address',
        placeholder: 'Enter your CMS email',
        required: true,
        type: 'email',
      },
      validators: {
        validation: ['email'],
      },
    },
    {
      key: 'password',
      type: 'input',
      templateOptions: {
        label: 'Password',
        placeholder: 'Enter password',
        required: true,
        type: 'password',
      },
    },
  ];

  onSubmit() {
    if (this.form.valid) {
      console.log('Login Data:', this.model);
      this.authService.login(this.model).subscribe(response => {
          if (response.success) {
            debugger
              console.log('Login Successful:', response);
              localStorage.setItem('auth_token', response.data.token);
              window.location.href = '/admin/posts';              
              alert('Login Successful! Token received.');
          } else {
              alert(`Login Failed: ${response.error || 'Check console.'}`);
          }
      });
      } else {
      console.error('Login form is invalid.');
    }
  }

  rediectToRegister() {
    window.location.href = '/register';
  }

}