@extends('layouts.admin')
@section('content')

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Lista de Apreensões</h1>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="card shadow rounded-4">
          <div class="card-body">
            <h5 class="card-title">Apreensões Registradas</h5>

            <a href="{{ route('apreensoes.create') }}" class="btn btn-primary mb-3">
            <i class="bi bi-plus-circle"></i> Novo Usuário
            </a>

            <table class="table table-striped align-middle">
              <thead>
                <tr>
                  <th>Nome</th>
                  <th>Documento</th>
                  <th>Descrição</th>
                  <th>Mercadorias</th>
                  <th>Medidas Tomadas</th>
                  <th>Ação</th>
                </tr>
              </thead>
              <tbody>
                @foreach($apreensoes as $apreensao)
                  <tr>
                    <td>{{ $apreensao->nome }}</td>
                    <td>{{ $apreensao->documento }}</td>
                    <td>{{ $apreensao->descricao }}</td>
                    <td>
                      @if($apreensao->mercadorias->count())
                        <ul>
                          @foreach($apreensao->mercadorias as $mercadoria)
                            <li>{{ $mercadoria->tipo }} (Qtde: {{ $mercadoria->quantidade }}, Peso: {{ $mercadoria->peso }}kg, Avaliação: {{ $mercadoria->avaliacao }})</li>
                          @endforeach
                        </ul>
                      @else
                        Nenhuma
                      @endif
                    </td>
                    <td>
                      @if($apreensao->medidas->count())
                        <span class="badge bg-success">Sim</span>
                      @else
                        <span class="badge bg-danger">Não</span>
                      @endif
                    </td>
                    <td>
                      @if($apreensao->medidas->count())
                        <button class="btn btn-warning btn-sm"
                          onclick="abrirModalEditar(
                            {{ $apreensao->id }},
                            '{{ $apreensao->documento }}',
                            '{{ $apreensao->medidas->first()->instituicao }}',
                            '{{ $apreensao->medidas->first()->outra_instituicao }}',
                            `{{ $apreensao->medidas->first()->descricao }}`,
                            {{ $apreensao->medidas->first()->id }}
                          )">
                          <i class="bi bi-pencil-square"></i> Editar
                        </button>

                        <form action="{{ route('medidas.destroy', $apreensao->medidas->first()->id) }}" method="POST" style="display:inline;">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Deseja realmente eliminar esta medida?')">
                            <i class="bi bi-trash"></i>
                          </button>
                        </form>
                      @else
                        <button class="btn btn-primary btn-sm" onclick="abrirModal({{ $apreensao->id }}, '{{ $apreensao->documento }}')">
                          <i class="bi bi-clipboard-plus"></i> Tomar Medida
                        </button>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>

            {{ $apreensoes->links() }}

          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<!-- Modal -->
<div class="modal fade" id="modalMedidas" tabindex="-1" aria-labelledby="modalMedidasLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form id="formMedidas" class="modal-content" method="POST" action="{{ route('medidas.store') }}">
      @csrf
      <input type="hidden" name="_method" id="inputMethod" value="POST">
      <div class="modal-header">
        <h5 class="modal-title" id="modalMedidasLabel">Tomar Medida</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="apreensao_id" id="inputApreensaoId">
        <input type="hidden" name="documento" id="inputDocumento">

        <!-- Etapa 2 -->
<div class="row">
  <div class="col-md-6 mb-3">
    <label for="nome" class="form-label">Nome</label>
    <input type="text" class="form-control" name="nome" id="nome" required>
  </div>

  <div class="col-md-6 mb-3">
    <label for="documento" class="form-label">Nº do Documento</label>
    <input type="text" class="form-control" name="documento" id="documento" required>
  </div>

  <div class="col-md-6 mb-3">
    <label for="instituicaoSelect" class="form-label">Instituição de Direito</label>
    <select class="form-select" name="instituicao" id="instituicaoSelect" onchange="verificarOutro1()">
      <option value="">Selecione...</option>
      <option value="SME">SME</option>
      <option value="Capitania">Capitania</option>
      <option value="Esquadra">Esquadra</option>
      <option value="Outro">Outro</option>
    </select>
  </div>

  <div class="col-md-6 mb-3" id="divOutroInstituicao" style="display: none;">
    <label class="form-label">Digite a instituição</label>
    <input type="text" class="form-control" name="outra_instituicao" placeholder="Digite a instituição">
  </div>

  <div class="col-md-6 mb-3">
    <label class="form-label">Correspondência</label>
    <input type="text" class="form-control" id="correspondenciaCount" readonly>
  </div>

  <div class="col-md-6 mb-3">
    <label class="form-label">Descrição da Medida</label>
    <textarea class="form-control" name="descricao" rows="3"></textarea>
  </div>
</div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Salvar</button>
      </div>
    </form>
  </div>
</div>

<script>
function abrirModal(apreensaoId, documento){
    const form = document.getElementById('formMedidas');
    form.action = "{{ route('medidas.store') }}";
    document.getElementById('inputMethod').value = 'POST';

    document.getElementById('inputApreensaoId').value = apreensaoId;
    document.getElementById('inputDocumento').value = documento;
    document.getElementById('instituicaoSelect').value = "";
    document.getElementById('divOutroInstituicao').style.display = "none";
    document.querySelector('input[name="outra_instituicao"]').value = "";
    document.querySelector('textarea[name="descricao"]').value = "";

    let total = 0;
    @foreach($apreensoes as $ap)
      if('{{ $ap->documento }}' === documento){
          total++;
      }
    @endforeach
    document.getElementById('correspondenciaCount').value = total;

    new bootstrap.Modal(document.getElementById('modalMedidas')).show();
}

function abrirModalEditar(apreensaoId, documento, instituicao, outraInstituicao, descricao, medidaId){
    const form = document.getElementById('formMedidas');
    form.action = '/medidas/' + medidaId;
    document.getElementById('inputMethod').value = 'PUT';

    document.getElementById('inputApreensaoId').value = apreensaoId;
    document.getElementById('inputDocumento').value = documento;

    let select = document.getElementById('instituicaoSelect');
    select.value = instituicao;
    document.getElementById('divOutroInstituicao').style.display = (instituicao === 'Outro') ? 'block' : 'none';
    document.querySelector('input[name="outra_instituicao"]').value = (instituicao === 'Outro') ? outraInstituicao : "";
    document.querySelector('textarea[name="descricao"]').value = descricao;

    let total = 0;
    @foreach($apreensoes as $ap)
      if('{{ $ap->documento }}' === documento){
          total++;
      }
    @endforeach
    document.getElementById('correspondenciaCount').value = total;

    new bootstrap.Modal(document.getElementById('modalMedidas')).show();
}

function verificarOutro(){
  let select = document.getElementById('instituicaoSelect');
  let divOutro = document.getElementById('divOutroInstituicao');
  divOutro.style.display = (select.value === 'Outro') ? 'block' : 'none';
}
</script>

{{-- Apreecao outro--}}
<script>
  function verificarOutro1() {
    const select = document.getElementById("instituicaoSelect");
    const outroDiv = document.getElementById("divOutroInstituicao");

    if (select.value === "Outro") {
      outroDiv.style.display = "block";
    } else {
      outroDiv.style.display = "none";
    }
  }
</script>


@endsection
