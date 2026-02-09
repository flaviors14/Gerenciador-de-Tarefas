<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Models\Task;

//Ver o formulário vazio
Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create'); 

//Salvar o formulário
Route::post('/tasks', [TaskController::class, 'store'])-> name('tasks.store');

//Ver a lista de tarefas
Route::get('/tasks/list',[TaskController::class, 'index'])->name('tasks.listar');

//Atualizar os dados
Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');

//Deletar uma tarefa
Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');