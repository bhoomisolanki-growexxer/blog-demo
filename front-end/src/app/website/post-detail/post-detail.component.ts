import { Component, OnInit } from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { PublicService } from '../../public.service';

@Component({
  selector: 'app-post-detail',
  templateUrl: './post-detail.component.html',
  styleUrls: ['./post-detail.component.scss']
})
export class PostDetailComponent implements OnInit {
  post: any = null;
  comments: any[] = [];
  loading = false;
  commentLoading = false;
  likeLoading = false;
  
  // Comment form
  commentForm = {
    author_name: '',
    author_email: '',
    content: ''
  };

  constructor(
    private route: ActivatedRoute,
    private router: Router,
    private publicService: PublicService
  ) { }

  ngOnInit(): void {
    const postId = this.route.snapshot.paramMap.get('id');
    if (postId) {
      this.loadPost(+postId);
      this.loadComments(+postId);
    }
  }

  loadPost(id: number): void {
    this.loading = true;
    this.publicService.getPost(id)
      .subscribe({
        next: (response) => {
          this.post = response.data;
          this.loading = false;
        },
        error: (error) => {
          console.error('Error loading post:', error);
          this.loading = false;
          this.router.navigate(['/']);
        }
      });
  }

  loadComments(postId: number): void {
    this.publicService.getComments(postId)
      .subscribe({
        next: (response) => {
          this.comments = response.data;
        },
        error: (error) => {
          console.error('Error loading comments:', error);
        }
      });
  }

  onSubmitComment(): void {
    if (!this.post || !this.commentForm.content.trim() || !this.commentForm.author_name.trim() || !this.commentForm.author_email.trim()) {
      return;
    }

    this.commentLoading = true;
    this.publicService.addComment(this.post.id, this.commentForm)
      .subscribe({
        next: (response) => {
          this.commentForm = { author_name: '', author_email: '', content: '' };
          this.loadComments(this.post.id);
          this.commentLoading = false;
          alert('Comment submitted successfully! It will be reviewed before publishing.');
        },
        error: (error) => {
          console.error('Error submitting comment:', error);
          this.commentLoading = false;
          alert('Error submitting comment. Please try again.');
        }
      });
  }

  onLikePost(): void {
    if (!this.post || this.likeLoading) {
      return;
    }

    this.likeLoading = true;
    this.publicService.likePost(this.post.id)
      .subscribe({
        next: (response) => {
          this.post.likes++;
          this.likeLoading = false;
        },
        error: (error) => {
          console.error('Error liking post:', error);
          this.likeLoading = false;
          if (error.status === 400) {
            alert('You have already liked this post!');
          } else {
            alert('Error liking post. Please try again.');
          }
        }
      });
  }

  formatDate(dateString: string): string {
    return new Date(dateString).toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });
  }

  goBack(): void {
    this.router.navigate(['/']);
  }
}
