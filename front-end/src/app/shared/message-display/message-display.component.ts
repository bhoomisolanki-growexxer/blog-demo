import { Component, OnInit } from '@angular/core';
import { MessageService, Message } from '../../message.service';

@Component({
  selector: 'app-message-display',
  templateUrl: './message-display.component.html',
  styleUrls: ['./message-display.component.scss']
})
export class MessageDisplayComponent implements OnInit {
  messages: Message[] = [];

  constructor(private messageService: MessageService) { }

  ngOnInit(): void {
    this.messageService.getMessages().forEach(message => {
      this.messages.push(message);
    });
  }

  removeMessage(message: Message): void {
    this.messageService.remove(message);
    const index = this.messages.indexOf(message);
    if (index > -1) {
      this.messages.splice(index, 1);
    }
  }

  getMessageClass(message: Message): string {
    const baseClass = 'message';
    return `${baseClass} message-${message.type}`;
  }

  getIconClass(message: Message): string {
    switch (message.type) {
      case 'success':
        return '✓';
      case 'error':
        return '✕';
      case 'warning':
        return '⚠';
      case 'info':
        return 'ℹ';
      default:
        return 'ℹ';
    }
  }

  trackByFn(index: number, message: Message): any {
    return message.title + message.content + message.type;
  }
}
