<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;

class Posts extends Component
{
    public $posts;
    public $showCreate = false;
    public $showEdit = false;

    public $title;
    public $body;
    public $postId;

    protected $rules = [
        'title' => 'required|string|max:255',
        'body'  => 'required|string',
    ];

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        $this->posts = Post::latest()->get();
    }

    // Create a new post
    public function save()
    {
        $this->validate();

        Post::create([
            'title'   => $this->title,
            'content' => $this->body, // match DB column
            'author'  => auth()->user()->name ?? 'Guest',
        ]);

        $this->resetForm();
        session()->flash('message', 'Post created successfully!');
    }

    // Start editing a post
    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->postId = $post->id;
        $this->title = $post->title;
        $this->body = $post->content; // match DB column

        $this->showCreate = true;
        $this->showEdit = true;
    }

    // Update post
    public function update()
    {
        $this->validate();

        $post = Post::findOrFail($this->postId);
        $post->update([
            'title'   => $this->title,
            'content' => $this->body,
        ]);

        $this->resetForm();
        session()->flash('message', 'Post updated successfully!');
    }

    // Delete a post
    public function delete($id)
    {
        Post::findOrFail($id)->delete();
        $this->loadPosts();
        session()->flash('message', 'Post deleted successfully!');
    }

    // Cancel or reset form
    public function cancel()
    {
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset(['title', 'body', 'postId', 'showCreate', 'showEdit']);
        $this->loadPosts();
    }

    public function createNew()
    {
        $this->reset(['title', 'body', 'postId', 'showEdit']);
        $this->showCreate = true;
    }

    public function render()
    {
        return view('livewire.posts.index');
    }
}
