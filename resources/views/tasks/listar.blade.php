<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefas Pendentes</title>
    <style>
        /* Estilo simples para organizar a tabela */
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        
        .btn-concluir {
            background-color: #28a745; /* Verde */
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
        .btn-concluir:hover { background-color: #218838; }
        
        .atrasada { color: red; font-weight: bold; }
        .no-tasks { text-align: center; color: #666; margin-top: 20px; }
    </style>
</head>
<body>

    <h1>Minhas Tarefas Pendentes</h1>

    <a href="{{ route('tasks.create') }}">Nova Tarefa +</a>
    
    @if($tasks->isEmpty())
        <div class="no-tasks">
            <h3>Nenhuma tarefa pendente! 🎉</h3>
            <p>Aproveite seu tempo livre.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 20%">Título</th>
                    <th style="width: 40%">Descrição</th>
                    <th style="width: 15%">Prazo</th>
                    <th style="width: 10%">Status</th>
                    <th style="width: 15%">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr>
                    <td><strong>{{ $task->title }}</strong></td>
                    <td>{{ $task->description ?? 'Sem descrição' }}</td>
                    
                    <td class="{{ $task->due_date < now() ? 'atrasada' : '' }}">
                        {{ $task->due_date ? date('d/m/Y', strtotime($task->due_date)) : 'Sem prazo' }}
                    </td>
                    
                    <td>{{ $task->status }}</td>
                    
                    <td>
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <input type="hidden" name="status" value="completed">
                            
                            <button type="submit" class="btn-concluir">
                                ✅ Concluir
                            </button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">

                           @csrf
                           @method('DELETE')
                            <button type="submit" class="btn-delete">
                                ❌ Excluir
                                
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>