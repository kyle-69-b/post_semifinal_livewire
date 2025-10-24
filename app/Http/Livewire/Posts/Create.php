<?php

namespace App\Http\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Create extends Component
{
    public $title;
    public $body;

    protected $rules = [
        'title' => 'required|string|max:255',
        'body'  => 'required|string',
    ];

    public function save()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'body' => $this->body,
        ]);

        $this->reset(['title', 'body']);
        $this->emitUp('postCreated');
    }

    public function cancel()
    {
        $this->emitUp('cancelCreate');
    }

    public function render()
    {
        return view('livewire.posts.create');
    }
}
