<?php
use function Livewire\Volt\{state};
use App\Models\Todo;

// ១. កំណត់ State (Variables)
state(['task' => '', 'todos' => fn () => Todo::all()]);

// ២. បង្កើត Action (Functions)
$addTodo = function () {
    // បញ្ជាក់លក្ខខណ្ឌ
    $this->validate(['task' => 'required|min:3']);

    // រក្សាទុកក្នុង Database
    Todo::create(['task' => $this->task]);

    // សម្អាត Input និង Refresh បញ្ជី
    $this->task = '';
    $this->todos = Todo::all();
};

$deleteTodo = function ($id) {
    Todo::find($id)->delete();
    $this->todos = Todo::all();
};
?>

<div class="p-5">
    <h2 class="text-xl font-bold">បញ្ជីការងាររបស់ខ្ញុំ</h2>

    <div class="flex gap-2 my-4">
        <input type="text" wire:model="task" class="border p-2 rounded" placeholder="បញ្ចូលការងារថ្មី...">
        <button wire:click="addTodo" class="bg-blue-500 text-white px-4 py-2 rounded">បន្ថែម</button>
    </div>
    @error('task') <span class="text-red-500">{{ $message }}</span> @enderror

    <ul class="mt-4">
        @foreach($todos as $todo)
            <li class="flex justify-between border-b py-2">
                {{ $todo->task }}
                <button wire:click="deleteTodo({{ $todo->id }})" class="text-red-500">លុប</button>
            </li>
        @endforeach
    </ul>
</div>
