@extends('layouts.admin')
@section('content')

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Movimentos Cadastrados</h1>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow rounded-4">
          <div class="card-body">
            <h5 class="card-title">Lista de Movimentos</h5>

            <a href="{{ route('movimentos.create') }}" class="btn btn-primary mb-3">
              <i class="bi bi-plus-circle"></i> Novo Movimento
            </a>

            <table class="table table-hover table-striped align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nome</th>
                  <th>Nacionalidade</th>
                  <th>Residência</th>
                  <th>Movimento</th>
                  <th>Data</th>
                  <th>Situação</th>
                  <th>Acompanhantes</th>
                  <th>Ações</th>
                </tr>
              </thead>
              <tbody>
                @forelse($movimentos as $movimento)
                  <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $movimento->nome }}</td>
                    <td>{{ $movimento->nacionalidade }}</td>
                    <td>{{ $movimento->residencia }}</td>
                    <td>{{ $movimento->movimento }}</td>
                    <td>{{ \Carbon\Carbon::parse($movimento->data)->format('d/m/Y') }}</td>
                    <td>
                      @if($movimento->situacao === 'Legal')
                        <span class="badge bg-success">Legal</span>
                      @else
                        <span class="badge bg-danger">Ilegal</span>
                      @endif
                    </td>
                    <td>
                      @php
                        $acompanhantes = is_array($movimento->acompanhantes) ? $movimento->acompanhantes : json_decode($movimento->acompanhantes, true);
                      @endphp
                      @if($acompanhantes && count($acompanhantes))
                        <button class="btn btn-info btn-sm" onclick='mostrarAcompanhantes(@json($acompanhantes), "{{ $movimento->nome }}")'>
                          <i class="bi bi-people"></i> Ver ({{ count($acompanhantes) }})
                        </button>
                      @else
                        <span class="text-muted">Nenhum</span>
                      @endif
                    </td>
                    <td>
                      <a href="#{{-- route('movimentos.edit', $movimento->id) --}}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                      </a>

                      <form action="#{{-- route('movimentos.destroy', $movimento->id) --}}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Deseja mesmo eliminar?')">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="9" class="text-center">Nenhum movimento cadastrado ainda.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>

            @if(method_exists($movimentos, 'links'))
              <div class="mt-3">
                {{ $movimentos->links() }}
              </div>
            @endif

          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<!-- Modal Acompanhantes -->
<div class="modal fade" id="modalAcompanhantes" tabindex="-1" aria-labelledby="modalAcompanhantesLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAcompanhantesLabel">Acompanhantes</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <ul id="listaModalAcompanhantes" class="list-group">
          <!-- Itens serão inseridos via JavaScript -->
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
function mostrarAcompanhantes(acompanhantes, nome){
  let lista = document.getElementById('listaModalAcompanhantes');
  lista.innerHTML = "";

  if(!acompanhantes || acompanhantes.length === 0){
    lista.innerHTML = "<li class='list-group-item'>Nenhum acompanhante cadastrado.</li>";
  } else {
    acompanhantes.forEach((item, index) => {
      lista.innerHTML += `<li class="list-group-item">
        ${item.crianca ? 'Criança' : ''} ${item.adulto ? 'Adulto' : ''} |
        Qtde: ${item.quantidade} |
        Idade Média: ${item.idade} |
        Familiar: ${item.familiar || '-'}
      </li>`;
    });
  }

  document.getElementById('modalAcompanhantesLabel').innerText = `Acompanhantes de ${nome}`;
  var myModal = new bootstrap.Modal(document.getElementById('modalAcompanhantes'));
  myModal.show();
}
</script>

@endsection
