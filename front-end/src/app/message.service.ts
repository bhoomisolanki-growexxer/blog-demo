import { Injectable } from '@angular/core';

export interface Message {
  type: 'success' | 'error' | 'warning' | 'info';
  title: string;
  content: string;
  duration?: number;
}

@Injectable({
  providedIn: 'root'
})
export class MessageService {
  private messages: Message[] = [];

  constructor() { }

  /**
   * Add a new message
   */
  add(message: Message): void {
    this.messages.push(message);
    
    // Auto remove message after duration
    if (message.duration && message.duration > 0) {
      setTimeout(() => {
        this.remove(message);
      }, message.duration);
    }
  }

  /**
   * Add success message
   */
  success(title: string, content: string = '', duration: number = 5000): void {
    this.add({
      type: 'success',
      title,
      content,
      duration
    });
  }

  /**
   * Add error message
   */
  error(title: string, content: string = '', duration: number = 7000): void {
    this.add({
      type: 'error',
      title,
      content,
      duration
    });
  }

  /**
   * Add warning message
   */
  warning(title: string, content: string = '', duration: number = 5000): void {
    this.add({
      type: 'warning',
      title,
      content,
      duration
    });
  }

  /**
   * Add info message
   */
  info(title: string, content: string = '', duration: number = 5000): void {
    this.add({
      type: 'info',
      title,
      content,
      duration
    });
  }

  /**
   * Get all messages
   */
  getMessages(): Message[] {
    return this.messages;
  }

  /**
   * Remove a specific message
   */
  remove(message: Message): void {
    const index = this.messages.indexOf(message);
    if (index > -1) {
      this.messages.splice(index, 1);
    }
  }

  /**
   * Clear all messages
   */
  clear(): void {
    this.messages = [];
  }

  /**
   * Clear messages by type
   */
  clearByType(type: Message['type']): void {
    this.messages = this.messages.filter(msg => msg.type !== type);
  }
}
