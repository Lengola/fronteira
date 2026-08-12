@extends('layouts.admin')
@section('content')

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Cadastro de Movimento</h1>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-10">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Formulário de Movimento</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="row g-3 needs-validation" novalidate method="POST" action="{{ route('movimentos.store') }}">
              @csrf

              <div class="col-md-6">
                <label for="nome" class="form-label">Nome Autor</label>
                <input type="text" class="form-control" name="nome" id="nome" required>
              </div>

              <div class="col-md-3">
                <label for="nacionalidade" class="form-label">Nacionalidade</label>
                <input type="text" class="form-control" name="nacionalidade" id="nacionalidade" required>
              </div>

              <div class="col-md-3">
                <label for="residencia" class="form-label">Residência</label>
                <input type="text" class="form-control" name="residencia" id="residencia" required>
              </div>

              <div class="col-md-2">
                <label class="form-label">Documento</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="document_type" id="radio_bi" value="bi" checked>
                    <label class="form-check-label" for="radio_bi">BI</label>
                </div>
              </div>

              <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="document_type" id="radio_passaporte" value="passaporte">
                    <label class="form-check-label" for="radio_passaporte">Passaporte</label>
                </div>
              </div>

              <div class="col-md-4">
                <label for="document_number" class="form-label">Nº do Documento</label>
                <input type="text" class="form-control" id="document_number" name="bi" required>
              </div>

              <div class="col-md-4">
                <label for="profissao" class="form-label">Profissão</label>
                <input type="text" class="form-control" name="profissao" id="profissao">
              </div>

              <div class="col-md-4">
                <label for="movimento" class="form-label">Movimento</label>
                <select class="form-select" name="movimento" id="movimento" required>
                  <option value="">Selecione...</option>
                  <option value="Entrada">Entrada</option>
                  <option value="Saída">Saída</option>
                  <option value="Estadia">Estadia</option>
                </select>
              </div>

              <div class="col-md-4">
                <label for="situacao" class="form-label">Situação</label>
                <select class="form-select" name="situacao" id="situacao" required>
                  <option value="">Selecione...</option>
                  <option value="Legal">Legal</option>
                  <option value="Ilegal">Ilegal</option>
                </select>
              </div>

              <div class="col-md-4">
                <label for="data" class="form-label">Data</label>
                <input type="date" class="form-control" name="data" id="data" required>
              </div>

              <div class="col-md-4">
                <label for="proveniencia" class="form-label">Proveniência</label>
                <select class="form-select" name="proveniencia" id="proveniencia" required onchange="mostrarOutro(this)">
                  <option value="">Selecione...</option>
                  <option value="RDC">RDC</option>
                  <option value="RC">RC</option>
                  <option value="Zâmbia">Zâmbia</option>
                  <option value="Outros">Outros</option>
                </select>
              </div>

              <div class="col-md-4" id="outroProvenienciaDiv" style="display:none;">
                <label for="outroProveniencia" class="form-label">Especifique</label>
                <input type="text" class="form-control" name="outroProveniencia" id="outroProveniencia">
              </div>

              <div class="col-md-4">
                <label for="genero" class="form-label">Gênero</label>
                <select class="form-select" name="genero" id="genero" required>
                  <option value="">Selecione...</option>
                  <option value="Masculino">Masculino</option>
                  <option value="Feminino">Feminino</option>
                </select>
              </div>

              <div class="col-md-4">
                <label for="idade" class="form-label">Idade</label>
                <input type="number" class="form-control" name="idade" id="idade" required min="0">
              </div>

              <div class="col-md-4">
                <label for="local_entrada" class="form-label">Local de Entrada</label>
                <input type="text" class="form-control" name="local_entrada" id="local_entrada" required>
              </div>

              <div class="col-md-4">
                <label for="quantidade" class="form-label">Acompanhados?</label>
                <select class="form-select" id="quantidade" onchange="abrirModal()">
                  <option value="">Selecione...</option>
                  <option value="Não">Não</option>
                  <option value="Sim">Sim</option>
                </select>
              </div>

              <div class="col-12">
                <input type="hidden" name="acompanhantes" id="inputAcompanhantes">
                <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Cadastrar</button>
              </div>
            </form>

            <div class="mt-4">
              <h6>Acompanhantes adicionados:</h6>
              <ul id="listaAcompanhantes" class="list-group"></ul>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<div class="modal fade" id="modalAcompanhantes" tabindex="-1" aria-labelledby="modalAcompanhantesLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAcompanhantesLabel">Cadastro de Acompanhantes</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="tipoCrianca">
              <label class="form-check-label" for="tipoCrianca">Criança</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="tipoAdulto">
              <label class="form-check-label" for="tipoAdulto">Adulto</label>
            </div>
          </div>
          <div class="col-md-3">
            <input type="number" class="form-control" id="quantidadeModal" placeholder="Quantidade">
          </div>
          <div class="col-md-3">
            <input type="number" class="form-control" id="idadeModal" placeholder="Idade Média">
          </div>
          <div class="col-md-3">
            <input type="text" class="form-control" id="familiarModal" placeholder="Familiar">
          </div>
          <div class="col-12">
            <button type="button" class="btn btn-success w-100 mt-2" onclick="adicionarAcompanhante()">
              <i class="bi bi-plus-circle"></i> Adicionar
            </button>
          </div>
        </div>
        <div class="mt-3">
          <ul id="itensModal" class="list-group"></ul>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function mostrarOutro(select){
  document.getElementById('outroProvenienciaDiv').style.display = select.value === 'Outros' ? 'block' : 'none';
}

let acompanhantes = [];

function abrirModal(){
  if(document.getElementById('quantidade').value === 'Sim'){
    var myModal = new bootstrap.Modal(document.getElementById('modalAcompanhantes'));
    myModal.show();
  }
}

function adicionarAcompanhante(){
  let crianca = document.getElementById('tipoCrianca').checked;
  let adulto = document.getElementById('tipoAdulto').checked;
  let quantidade = document.getElementById('quantidadeModal').value;
  let idade = document.getElementById('idadeModal').value;
  let familiar = document.getElementById('familiarModal').value;

  if(!crianca && !adulto) return alert("Selecione criança ou adulto.");
  if(!quantidade || !idade) return alert("Preencha quantidade e idade.");

  acompanhantes.push({crianca, adulto, quantidade, idade, familiar});
  atualizarLista();
}

function atualizarLista(){
  let lista = document.getElementById('listaAcompanhantes');
  lista.innerHTML = "";
  acompanhantes.forEach((item, index) => {
    lista.innerHTML += `<li class="list-group-item">
      ${item.crianca ? 'Criança' : ''} ${item.adulto ? 'Adulto' : ''} |
      Qtde: ${item.quantidade} | Idade: ${item.idade} | Familiar: ${item.familiar}
      <button class="btn btn-sm btn-danger float-end" onclick="removerAcompanhante(${index})">
        <i class="bi bi-trash"></i>
      </button>
    </li>`;
  });

  document.getElementById('itensModal').innerHTML = lista.innerHTML;
  document.getElementById('inputAcompanhantes').value = JSON.stringify(acompanhantes);
}

function removerAcompanhante(index){
  acompanhantes.splice(index, 1);
  atualizarLista();
}
</script>

@endsection
