<div class="grid place-content-center h-screen gap-2">
    <ul class="menu bg-base-200 rounded-box w-90">
        @forelse($todos as $todo => $row)
        <li>
            <div @class(['line-through'=> $row->is_completed]) wire:click="toggleCompletion({{ $row->id }})">
                <div>
                    {{ $row->title }}
                </div>
                <button class="badge badge-sm badge-error" wire:click="deleteTodo({{ $row->id }})">Delete</button>
            </div>
        </li>
        @empty
        <li>
            <div>
                No Tasks Available
            </div>
        </li>
        @endforelse
    </ul>

    <!-- Open the modal using ID.showModal() method -->
    <button class="btn btn-primary" wire:click="$set('showModalAddTask', '1')">Add New Task</button>
    <dialog {{ $showModalAddTask ? 'open' : '' }} class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold">Add Todo!</h3>
            <form class="py-4" wire:submit="addTodo">
                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Masukan Title Anda</legend>
                    <input type="text" @class(['input w-full', 'input-error'=> $errors->first('title')]) wire:model="title" placeholder="Type here" />
                    @error('title') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </fieldset>
                <div class="modal-action">
                    <button type="button" class="btn" wire:click="$set('showModalAddTask', '0')">Close</button>
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </dialog>
</div>
