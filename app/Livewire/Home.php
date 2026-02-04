<?php

namespace App\Livewire;

use App\Models\Todo;
use Livewire\Component;

class Home extends Component
{
    // set status modal untuk add task
    public $showModalAddTask = false;

    // set title untuk task baru
    public $title = '';

    // function untuk menambahkan task baru
    public function addTodo()
    {
        // validasi input
        $this->validate([
            // vadidasi title harus diisi, maksimal 255 karakter
            'title' => 'required|string|max:255',
        ]);

        // jika validasi berhasil, simpan task baru ke database
        Todo::create([
            'title' => $this->title,
        ]);

        // tutup modal dan reset input
        $this->reset(['title', 'showModalAddTask']);
    }

    // function untuk toggle status task
    // parameter: id task = $todoId
    public function toggleCompletion($todoId)
    {
        // cari task berdasarkan id
        $todo = Todo::find($todoId);
        // jika task ditemukan, toggle status is_completed
        if ($todo) {
            // ubah status is_completed
            // jika true jadi false, jika false jadi true
            $todo->is_completed = !$todo->is_completed;
            // simpan perubahan
            $todo->save();
        }
    }
    // function untuk menghapus task
    public function deleteTodo($todoId)
    {
        // cari task berdasarkan id
        $todo = Todo::find($todoId);
        // jika task ditemukan, hapus task
        if ($todo) {
            $todo->delete();
        }
    }

    // render function untuk menampilkan data ke view
    public function render()
    {   
        // ambil semua data todo dari database, urutkan berdasarkan is_completed
        $todos = Todo::orderBy('is_completed')->get();
        // semua data yang akan dikirim ke view
        $data = [
            // toodo data diambil dari database
            'todos' => $todos,
        ];
        // $data dikirim ke view livewire.home
        return view('livewire.home', $data);
    }
}
