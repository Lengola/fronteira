@extends('layouts.admin')
@section('content')

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Cadastro de Apreensão</h1>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-10">

        <div class="card shadow-sm rounded-4">
          <div class="card-body">
            <h5 class="card-title">Formulário de Apreensão</h5>

            {{-- MENSAGENS DE ERRO E SUCESSO --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form class="row g-3 needs-validation" novalidate method="POST" action="{{ route('apreensoes.store') }}">
              @csrf

              <div class="col-md-6">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control" name="nome" id="nome" required>
              </div>

              <div class="col-md-6">
                <label for="documento" class="form-label">Nº do Documento</label>
                <input type="text" class="form-control" name="documento" id="documento" required>
              </div>

              <div class="col-md-12">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" name="descricao" id="descricao" rows="3" required></textarea>
              </div>

              <div class="col-md-6">
                <label class="form-label">Possui Mercadoria?</label>
                <select class="form-select" id="temMercadoria" onchange="abrirModalMercadoria()">
                  <option value="Não">Não</option>
                  <option value="Sim">Sim</option>
                </select>
              </div>

              <input type="hidden" name="mercadorias" id="inputMercadorias">

              <div class="col-12">
                <button class="btn btn-primary w-100" type="submit">
                  <i class="bi bi-save"></i> Cadastrar
                </button>
              </div>
            </form>

            <div class="mt-4">
              <h6>Mercadorias adicionadas:</h6>
              <ul id="listaMercadorias" class="list-group"></ul>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<!-- MODAL MERCADORIAS -->
<div class="modal fade" id="modalMercadorias" tabindex="-1" aria-labelledby="modalMercadoriasLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h5 class="modal-title" id="modalMercadoriasLabel">Cadastro de Mercadoria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Tipo de Mercadoria</label>
            <select class="form-select" id="tipoMercadoria" onchange="outroTipo()">
              <option value="">Selecione...</option>
              <option value="G/O">G/O</option>
              <option value="G/A">G/A</option>
              <option value="Cestabasica">Cesta Básica</option>
              <option value="Arma">Arma</option>
              <option value="Outro">Outro</option>
            </select>
          </div>
          <div class="col-md-4" id="outroTipoDiv" style="display:none;">
            <label class="form-label">Especifique</label>
            <input type="text" class="form-control" id="outroTipoInput">
          </div>
          <div class="col-md-2">
            <label class="form-label">Quantidade</label>
            <input type="number" class="form-control" id="quantidadeMercadoria">
          </div>
          <div class="col-md-2">
            <label class="form-label">Peso (Kg)</label>
            <input type="number" class="form-control" id="pesoMercadoria" step="0.01">
          </div>
          <div class="col-md-4 mt-2">
            <label class="form-label">Avaliação</label>
            <input type="text" class="form-control" id="avaliacaoMercadoria">
          </div>
          <div class="col-12">
            <button type="button" class="btn btn-success w-100 mt-3" onclick="adicionarMercadoria()">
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
let mercadorias = [];

function abrirModalMercadoria(){
  if(document.getElementById('temMercadoria').value === 'Sim'){
    let modal = new bootstrap.Modal(document.getElementById('modalMercadorias'));
    modal.show();
  }
}

function outroTipo(){
  let tipo = document.getElementById('tipoMercadoria').value;
  document.getElementById('outroTipoDiv').style.display = (tipo === 'Outro') ? 'block' : 'none';
}

function adicionarMercadoria(){
  let tipo = document.getElementById('tipoMercadoria').value;
  let outroTipo = document.getElementById('outroTipoInput').value;
  let quantidade = document.getElementById('quantidadeMercadoria').value;
  let peso = document.getElementById('pesoMercadoria').value;
  let avaliacao = document.getElementById('avaliacaoMercadoria').value;

  if(tipo === ''){
    alert('Escolha o tipo da mercadoria.');
    return;
  }

  if(tipo === 'Outro' && outroTipo === ''){
    alert('Informe o tipo se for Outro.');
    return;
  }

  if(!quantidade || !peso){
    alert('Preencha quantidade e peso.');
    return;
  }

  mercadorias.push({
    tipo: (tipo === 'Outro' ? outroTipo : tipo),
    quantidade,
    peso,
    avaliacao
  });

  atualizarLista();
}

function atualizarLista(){
  let lista = document.getElementById('listaMercadorias');
  lista.innerHTML = "";
  mercadorias.forEach((item, index) => {
    lista.innerHTML += `<li class="list-group-item d-flex justify-content-between align-items-center">
      ${item.tipo} | Qtde: ${item.quantidade} | Peso: ${item.peso}Kg | Avaliação: ${item.avaliacao}
      <button class="btn btn-sm btn-danger" onclick="removerMercadoria(${index})">
        <i class="bi bi-trash"></i>
      </button>
    </li>`;
  });

  // também atualiza a lista no modal
  let modalList = document.getElementById('itensModal');
  modalList.innerHTML = lista.innerHTML;

  // atualiza input escondido com JSON
  document.getElementById('inputMercadorias').value = JSON.stringify(mercadorias);
}

function removerMercadoria(index){
  mercadorias.splice(index, 1);
  atualizarLista();
}

document.querySelector('form').addEventListener('submit', function(){
  document.getElementById('inputMercadorias').value = JSON.stringify(mercadorias);
});
</script>

@endsection
