<?php

use Livewire\Component;

use Livewire\Attributes\Title;

new class extends Component {
    //public string $todo = '';
    public array $todos = [];

    #[Title('Create Post')]
    public function addTodo($todo)
    {
        $this->todos[] = $todo;
       // dd($this->todos);
    }
};
?>
<div class="flex flex-col items-center justify-center h-screen">
    {{-- <div x-data="{ todo: '' }"> --}}
        <input type="text" x-model="todo">

        <button x-on:click="$wire.addTodo(todo)">Add Todo</button>
    {{-- </div> --}}
    <ul>
    @foreach($todos as $item)
        <li>{{ $item }}</li>
    @endforeach
</ul>

</div>
