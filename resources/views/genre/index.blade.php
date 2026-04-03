@extends('layouts.app')

@section('content')

<div class="content-wrapper">
    <section>
        <div class="flex justify-between items-center mb-6">
            <h2>🎭 Gêneros</h2>
            
            <div class="btn-group">
                <!-- Botão Primary (Azul) - Abre a modal -->
                <button class="btn-primary" onclick="openModal()">
                    ➕ Novo Gênero
                </button>
            </div>
        </div>
        
        <div class="genres-container">
            <table class="genres-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Gênero</th>
                        <th style="text-align: right; padding: 0.5rem 5rem 0.5rem 1rem;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($genres as $genre)
                    <tr>
                        <td> </td>
                        <td>
                            <span class="genre-icon">{{ $genre->icon ?? '🎬' }}</span>
                            {{ $genre->name }}
                        </td>
                        <td class="actions-cell">
                            <button class="btn-success btn-sm" onclick="openEditModal({{ $genre->id }}, '{{ $genre->name }}')">
                                ✏️ Editar
                            </button>
                            
                        <form action="{{ route('genres.destroy', $genre->id) }}" method="POST" class="inline" id="delete-form-{{ $genre->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-danger btn-sm" onclick="confirmDelete({{ $genre->id }}, '{{ $genre->name }}')">
                                🗑️ Deletar
                            </button>
                        </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>

<!-- MODAL PARA CRIAR GÊNERO -->
<div id="createModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>➕ Criar Novo Gênero</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        
        <form id="createGenreForm" action="{{ route('genres.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="name">Nome do Gênero</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Ex: Ação, Comédia, Drama...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn-primary">Salvar Gênero</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL PARA EDITAR GÊNERO -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>✏️ Editar Gênero</h3>
            <span class="close" onclick="closeEditModal()">&times;</span>
        </div>
        
        <form id="editGenreForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit_name">Nome do Gênero</label>
                    <input type="text" id="edit_name" name="name" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" onclick="closeEditModal()">Cancelar</button>
                <button type="submit" class="btn-primary">Atualizar Gênero</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Estilos dos Botões */
    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: white;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        gap: 0.5rem;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        background: linear-gradient(135deg, #e5e7eb, #d1d5db);
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        gap: 0.5rem;
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #d1d5db, #9ca3af);
        transform: translateY(-2px);
    }

    .btn-success {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 500;
        color: white;
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        gap: 0.5rem;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-2px);
    }

    .btn-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 500;
        color: white;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        gap: 0.5rem;
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-2px);
    }

    .btn-sm {
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
    }

    /* Estilos da Modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .modal-content {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        margin: 5% auto;
        width: 90%;
        max-width: 500px;
        border-radius: 1rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(139, 92, 246, 0.3);
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(139, 92, 246, 0.2);
    }

    .modal-header h3 {
        color: white;
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
    }

    .close {
        color: #94a3b8;
        font-size: 1.75rem;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
        line-height: 1;
    }

    .close:hover {
        color: #ef4444;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        display: block;
        color: #cbd5e1;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .form-control {
        width: 100%;
        padding: 0.625rem 0.875rem;
        background: rgba(51, 65, 85, 0.8);
        border: 1px solid rgba(139, 92, 246, 0.3);
        border-radius: 0.5rem;
        color: white;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }

    .form-control-color {
        width: 100%;
        height: 40px;
        padding: 0.375rem;
        background: rgba(51, 65, 85, 0.8);
        border: 1px solid rgba(139, 92, 246, 0.3);
        border-radius: 0.5rem;
        cursor: pointer;
    }

    textarea.form-control {
        resize: vertical;
        font-family: inherit;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        padding: 1.25rem 1.5rem;
        border-top: 1px solid rgba(139, 92, 246, 0.2);
    }

    .inline {
        display: inline;
    }

    /* Layout da tabela */
    .flex {
        display: flex;
    }

    .justify-between {
        justify-content: space-between;
    }

    .items-center {
        align-items: center;
    }

    .mb-6 {
        margin-bottom: 1.5rem;
    }

    .btn-group {
        display: flex;
        gap: 0.75rem;
    }

    .genres-container {
        background: rgba(30, 41, 59, 0.6);
        backdrop-filter: blur(10px);
        border-radius: 1rem;
        padding: 1.5rem;
        border: 1px solid rgba(139, 92, 246, 0.2);
        overflow-x: auto;
    }

    .genres-table {
        width: 100%;
        border-collapse: collapse;
    }

    .genres-table thead {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(236, 72, 153, 0.2));
        border-bottom: 2px solid rgba(139, 92, 246, 0.4);
    }

    .genres-table th {
        padding: 1rem;
        text-align: left;
        color: white;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .genres-table td {
        padding: 0.875rem 1rem;
        color: #cbd5e1;
        border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    }

    .genres-table tbody tr:hover {
        background: rgba(139, 92, 246, 0.1);
    }

    .genre-icon {
        font-size: 1.125rem;
        margin-right: 0.5rem;
    }

    .actions-cell {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end; 
        align-items: center;
    }

    /* Responsivo */
    @media (max-width: 768px) {
        .flex {
            flex-direction: column;
            gap: 1rem;
        }

        .btn-group {
            width: 100%;
        }

        .btn-primary, .btn-secondary {
            flex: 1;
        }

        .actions-cell {
            flex-direction: column;
        }

        .modal-content {
            width: 95%;
            margin: 10% auto;
        }
    }
</style>

<script>
    // Abrir modal de criar
    function openModal() {
        document.getElementById('createModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    // Fechar modal de criar
    function closeModal() {
        document.getElementById('createModal').style.display = 'none';
        document.getElementById('createGenreForm').reset();
        document.body.style.overflow = 'auto';
    }

    // Abrir modal de editar
    function openEditModal(id, name) {
        const form = document.getElementById('editGenreForm');
        form.action = `/genero/${id}`;
        document.getElementById('edit_name').value = name;
        document.getElementById('editModal').style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    // Fechar modal de editar
    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
        document.getElementById('editGenreForm').reset();
        document.body.style.overflow = 'auto';
    }

    // Fechar modal ao clicar fora
    window.onclick = function(event) {
        const createModal = document.getElementById('createModal');
        const editModal = document.getElementById('editModal');
        
        if (event.target === createModal) {
            closeModal();
        }
        if (event.target === editModal) {
            closeEditModal();
        }
    }

    // Fechar modal com tecla ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeModal();
            closeEditModal();
        }
    });

    // Mostrar mensagem de sucesso se houver na sessão
    @if(session('success'))
     Swal.fire({title: "{{ session('success') }}",  theme: 'dark', icon: "success",draggable: true});
    @endif

    @if(session('error'))
     Swal.fire({title: "{{ session('error') }}",  theme: 'dark', icon: "error",draggable: true});
    @endif

    function confirmDelete(id, name) {
    Swal.fire({
        title: 'Tem certeza?',
        theme: 'dark',
        text: `Você está prestes a deletar o gênero "${name}". Esta ação não poderá ser desfeita!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, deletar!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submeter o formulário
            document.getElementById(`delete-form-${id}`).submit();
        }
    });
}
</script>

@endsection