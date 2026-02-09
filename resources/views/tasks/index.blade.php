<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Tarefa</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        
        /* Estilo para os inputs */
        input[type="text"], input[type="date"], textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box; /* Garante que o padding não estoure a largura */
        }

        /* Botão de Salvar (Verde) */
        .btn-save {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }

        /* Botão de Listar (Azul) - É um link <a> disfarçado de botão */
        .btn-list {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none; /* Remove o sublinhado do link */
            border-radius: 5px;
            font-size: 16px;
            margin-left: 10px; /* Espaço entre os botões */
        }

        .btn-save:hover { background-color: #218838; }
        .btn-list:hover { background-color: #0069d9; }
    </style>
</head>
<body>

    <h1>Criar Nova Tarefa</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div>
            <label for="title"><strong>Título da Tarefa:</strong></label>
            <input type="text" id="title" name="title" placeholder="Ex: Comprar café" required>
        </div>

        <br>

        <div>
            <label for="description"><strong>Descrição (Opcional):</strong></label>
            <textarea id="description" name="description" rows="4" placeholder="Detalhes da tarefa..."></textarea>
        </div>

        <br>

        <div>
            <label for="due_date"><strong>Prazo de Entrega:</strong></label>
            <input type="date" id="due_date" name="due_date">
        </div>

        <br><br>

        <div>
            <button type="submit" class="btn-save">Salvar Tarefa</button>

            <a href="{{ route('tasks.listar') }}" class="btn-list">Ver Tarefas Pendentes</a>
        </div>
    

    </form>

</body>
</html>