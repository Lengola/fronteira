@extends('layouts.admin')
@section('content')
{{----- TUDO sobre Foto--}}

 <script>
  function previewImagem() {
    var input = document.getElementById('imagem');
    var imagemPreview = document.getElementById('imagem-preview');
    if (input.files && input.files[0]) {
      var leitor = new FileReader();
      leitor.onload = function(e) {
        imagemPreview.src = e.target.result;
      }
      leitor.readAsDataURL(input.files[0]);
    }
  }
</script>

{{---------------------------------}}
{{--modal acompanhate --}}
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
          <ul id="itensModalAcompanhantes" class="list-group"></ul>
        </div>
      </div>
    </div>
  </div>
</div>
{{--end modal acompanhates--}}
{{--Logica que faz funcionar e toda manipulacao acompanhate--}}
<script>
let acompanhantes = [];

function abrirModal(){
  if(document.getElementById('acompanhado').value === 'Sim'){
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
  atualizarListaAcompanhantes();
}

function atualizarListaAcompanhantes(){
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

  document.getElementById('itensModalAcompanhantes').innerHTML = lista.innerHTML;
  document.getElementById('inputAcompanhantes').value = JSON.stringify(acompanhantes);
}

function removerAcompanhante(index){
  acompanhantes.splice(index, 1);
  atualizarListaAcompanhantes();
}
</script>
{{-- end tudo sobre acompanhante--}}

{{----}}

<main id="main" class="main">
  <div class="pagetitle">
    <h1>Cadastro de Movimento</h1>
  </div>

  <section class="section">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body pt-4">


<!-----Mensagem de retorno ---->
@if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif
          @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
          @endif
          @if ($errors->any())
            <div class="alert alert-warning">
              <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

{{--------------------------------------------}}
@if(session('registro'))
    <div class="alert alert-info mt-3">
        <strong>Movimento:</strong> ID {{ session('registro.id_movimento') }},
        Pessoa: {{ session('registro.nome') }}

        <br>
        <a href="{{ route('veiculos.create', [
                'id_movimento' => session('registro.id_movimento'),
                'pessoa_id'    => session('registro.pessoa_id'),
                'nome'         => session('registro.nome')
            ]) }}"
           class="btn btn-primary btn-sm mt-2">
           Cadastrar Veículo para {{ session('registro.nome') }}
        </a>
    </div>
@endif
{{-- -------------------------------------------- --}}
<form method="POST" action="{{ route('pessoas.pesquisar-bi') }}">
    @csrf
    <div class="row align-items-end">
        <div class="col-md-6">
            <label for="n_doc" class="form-label">Número do BI</label>
            <input type="text" class="form-control" id="n_doc" name="n_doc" value="{{ old('n_doc', $bi_informado ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label d-block">&nbsp;</label> <!-- espaço para alinhar com input -->
            <button type="submit" class="btn btn-info w-100">Pesquisar BI</button>
        </div>
    </div>
</form>

    <hr>
{{--------------------------------------------}}

          <form class="row g-3 needs-validation" id="multiStepForm" novalidate method="POST" action="{{ route('registro_movimentos.store') }}" enctype="multipart/form-data">
            @csrf
              <!-- Foto -->
            <div class="col-md-4">
              <div class="foto mb-2">
                <img src="{{ old('foto')
                ? asset('storage/' . old('foto'))
                : (isset($pessoa) && $pessoa->foto
                    ? asset('storage/' . $pessoa->foto)
                    : asset('assets/img/Camera.JPG')) }}"
                width="80px"
                id="imagem-preview"
                alt="Imagem Preview">



              </div>
              <div class="form-floating">
                <input type="file" class="form-control mark" name="image" id="imagem" onchange="previewImagem()">
                <label for="imagem">Anexar Foto</label>
              </div>
            </div>

            {{-- Etapa 1 --}}
            <div id="step1" class="row">
              <div class="col-md-6">
                <label class="form-label">Nome Autor</label>
                <input type="text" class="form-control" name="nome" value="{{ old('nome',$pessoa->nome ?? '') }}" required>
              </div>

              <div class="col-md-3">
                <label class="form-label">Nacionalidade</label>
                <input type="text" class="form-control" name="nacionalidade" value="{{ old('n_doc',$pessoa->nacionalidade ?? '') }}" required>
              </div>


                <div class="col-md-3">
                <label class="form-label">Pai</label>
                <input type="text" class="form-control" name="pai" value="{{ old('pai',$pessoa->pai ?? '') }}" required>
              </div>

                <div class="col-md-3">
                <label class="form-label">Mãe</label>
                <input type="text" class="form-control" name="mae" value="{{ old('mae',$pessoa->mae ?? '') }}" required>
              </div>



              <!-- Botão para abrir modal da morada -->
            <div class="col-md-3">
                <br>
              <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalMorada">
                Residência
              </button>
            </div>

              @php
                  $documentType = old('document_type', $pessoa->tipo_doc ?? 'bi');
              @endphp

              <div class="col-md-2">
                  <label class="form-label">Documento</label>
                  <div class="form-check">
                      <input class="form-check-input" type="radio" name="document_type" value="bi"
                          {{ strcasecmp($documentType, 'bi') === 0 ? 'checked' : '' }}>
                      <label class="form-check-label">BI</label>
                  </div>
              </div>

              <div class="col-md-2">
                  <label class="form-label d-block">&nbsp;</label>
                  <div class="form-check">
                      <input class="form-check-input" type="radio" name="document_type" value="passaporte"
                          {{ strcasecmp($documentType, 'passaporte') === 0 ? 'checked' : '' }}>
                      <label class="form-check-label">Passaporte</label>
                  </div>
              </div>

              <div class="col-md-4">
                <label class="form-label">Nº do Documento</label>
                <input type="text" class="form-control" name="n_doc" value="{{ old('n_doc',$pessoa->n_doc ?? '') }}" required>
              </div>

              <div class="col-md-4">
                <label class="form-label">Profissão</label>
                <input type="text" class="form-control" name="profissao" value="{{ old('profissao',$pessoa->profissao ?? '') }}">
              </div>

              <div class="col-md-4">
                <label class="form-label">Gênero</label>
                <select class="form-select" name="genero"  required>
                  <option value="">Escolha...</option>
                  <option value="Masculino" {{ old('sexo', $pessoa->sexo ?? '') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
    <option value="Feminino" {{ old('sexo', $pessoa->sexo ?? '') == 'Feminino' ? 'selected' : '' }}>Feminino</option>
                </select>
              </div>



              <div class="col-md-4">
                <label class="form-label">Movimento</label>
                <select class="form-select" name="movimento" required>
                  <option value="">Selecione...</option>
                  <option value="Entrada">Entrada</option>
                  <option value="Saída">Saída</option>
                  <!--option value="Estadia">Estadia</option-->
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label">Situação</label>
                <select class="form-select" name="situacao" required>
                  <option value="">Selecione...</option>
                  <option value="Legal">Legal</option>
                  <option value="Ilegal">Ilegal</option>
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label">Data</label>
                <input type="date" class="form-control" name="data" required>
              </div>

              <div class="col-md-4">
                <label class="form-label">Proveniência</label>
                <select class="form-select" name="proveniencia" onchange="mostrarOutro(this)" required>
                  <option value="">Selecione...</option>
                  <option value="RDC">RDC</option>
                  <option value="RC">RC</option>
                  <option value="Zâmbia">Zâmbia</option>
                  <option value="Outro">Outro</option>
                </select>
              </div>

              <div class="col-md-4" id="outroProvenienciaDiv" style="display: none;">
                <label class="form-label">Especifique</label>
                <input type="text" class="form-control" name="outro_proveniencia">
              </div>

              <div class="col-md-4">
                <label class="form-label">Idade</label>
                <input type="number" class="form-control" name="idade" required min="0">
              </div>

              <div class="col-md-4">
                <label class="form-label">Local de Entrada</label>
                <input type="text" class="form-control" name="local_entrada" required>
              </div>

              <div class="col-md-4">
                <label for="acompanhado" class="form-label">Acompanhados?</label>
                <select class="form-select" id="acompanhado" onchange="abrirModal()">
                  <option value="">Selecione...</option>
                  <option value="Não">Não</option>
                  <option value="Sim">Sim</option>
                </select>
              </div>

              <div class="text-end mt-4">
                <button type="button" class="btn btn-primary" onclick="proximaEtapa()">Próximo</button>
              </div>
            </div>


            <!---->

             {{--Modal Residencia/Morada---}}
                   <!--  Campos da Morada escondidos, via modal -->
            <div class="modal fade" id="modalMorada" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Cadastrar Morada</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="mb-2">
                      <input type="text" form="multiStepForm" name="pais" value="{{ old('pais',optional($pessoa->morada)->pais ?? '') }}" class="form-control" placeholder="País">
                    </div>
                    <div class="mb-2">
                      <input type="text" form="multiStepForm" name="provincia" value="{{ old('provincia',optional($pessoa->morada)->provincia ?? '') }}" class="form-control" placeholder="Província">
                    </div>
                    <div class="mb-2">
                      <input type="text" form="multiStepForm" name="municipio" value="{{ old('municipio',optional($pessoa->morada)->municipio ?? '') }}" class="form-control" placeholder="Município">
                    </div>
                    <div class="mb-2">
                      <input type="text" form="multiStepForm" name="bairro" value="{{ old('bairro',optional($pessoa->morada)->bairro?? '') }}" class="form-control" placeholder="Bairro">
                    </div>
                    <div class="mb-2">
                      <input type="text" form="multiStepForm" name="rua" value="{{ old('rua',optional($pessoa->morada)->rua ?? '') }}" class="form-control" placeholder="Rua">
                    </div>
                    <div class="mb-2">
                      <textarea name="desc_morada" form="multiStepForm" class="form-control" placeholder="Descrição">{{ old('desc_morada',optional($pessoa->morada)->desc ?? '') }}</textarea>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                  </div>
                </div>
              </div>
            </div>


                {{------------------------------------}}


            {{-- end etapa 1--}}
            {{-- Etapa 2 --}}
            <div id="step2" class="row" style="display: none;">
              {{-- Espaço reservado para arquivos, veículos, instituições, meios, descrição --}}
             {{-- <div class="col-md-6">
                <label class="form-label">Foto/Arquivo</label>
                <input type="file" class="form-control" name="arquivo">
              </div>

              <div class="col-md-6">
                <label class="form-label">Descrição</label>
                <textarea class="form-control" name="descricao"></textarea>
              </div>
              --}}

              {{-- Etapa 2--}}
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Possui Mercadoria?</label>
                        <select class="form-select" id="temMercadoria" onchange="abrirModalMercadoria()">
                        <option value="Não">Não</option>
                        <option value="Sim">Sim</option>
                        </select>
                    </div>


                                      {{-- Tomar decisao--}}

                  <!-- Instituição de Direito -->
                  <div class="col-md-3 mb-3">
                    <label class="form-label">Instituição de Direito</label>
                    <select class="form-select" name="instituicao" id="instituicaoSelect" onchange="verificarOutro()">
                      <option value="">Selecione...</option>
                      <option value="SME">SME</option>
                      <option value="Capitania">Capitania</option>
                      <option value="Esquadra">Esquadra</option>
                      <option value="Outro">Outro</option>
                    </select>
                  </div>

                  <!-- Campo de Outra Instituição -->
                  <div class="col-md-4 mb-3" id="divOutroInstituicao" style="display: none;">
                    <label class="form-label">Outra Instituição</label>
                    <input type="text" class="form-control" name="outra_instituicao" placeholder="Digite a instituição">
                  </div>

                  <!-- Correspondência -->
                  <div class="col-md-2 mb-3">
                    <label class="form-label">Correspondência</label>
                    <input type="text" class="form-control" id="correspondenciaCount" readonly placeholder="Automático">
                  </div>

                  {{--Meios---}} <b></b>
                  <div class="col-md-3 mb-4">
                  <label for="meioTransporte">Meio de Transporte:</label>
                  <select name="meio_transporte" id="meio_transporte" class="form-select" onchange="mostrarOutroCampo()">
                    <option value="">Selecione um meio</option>
                    <option value="embarcacao">Embarcação</option>
                    <option value="veiculo">Veículo</option>
                    <option value="outro">Outro meio</option>
                  </select>

                  <div id="campoOutro" class="" style="display: none;">
                    <span class="col-md-4 mb-3">
                    <label for="outroMeio">Especifique o outro meio:</label>
                    <input type="text" name="outro_meio" id="outroMeio" class="form-control" placeholder="Digite o outro meio">
                      </span>
                  </div>
                </div>



                  <!-- Descrição do meio -->
                  <div class="col-md-3 mb-3">
                    <label class="form-label">Descrição do Meio</label>
                    <textarea class="form-control" name="descricao_do_meio" rows="3" placeholder="Digite a descrição..."></textarea>
                  </div>

                  <!-- Outras funcoes -->
                  <div class="col-md-3 mb-3">
                    <label class="form-label"> <b> Outras Informações</b></label>
                    <textarea class="form-control" name="outras_informacao" rows="3" placeholder="Digite a descrição..."></textarea>
                  </div>



                </div>



                <input type="hidden" name="mercadorias" id="inputMercadorias">



                {{-- --}}


              <input type="hidden" name="acompanhantes" id="inputAcompanhantes">

              <div class="text-end mt-4">
                <button type="button" class="btn btn-secondary" onclick="etapaAnterior()">Anterior</button>
                <button type="submit" class="btn btn-success">Cadastrar</button>
              </div>
            </div>

          </form>
           <!-- lista os acopanhates  -->
           <div class="mt-4">
              <h6>Acompanhantes adicionados:</h6>
              <ul id="listaAcompanhantes" class="list-group"></ul>
         </div>

           <div class="mt-4">
              <h6>Mercadorias adicionadas:</h6>
              <ul id="listaMercadorias" class="list-group"></ul>
            </div>


        </div>
      </div>
    </div>
  </section>
</main>

{{-- Scripts para troca de etapas e campos dinâmicos --}}
<script>
  function proximaEtapa() {
    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = 'flex';
  }

  function etapaAnterior() {
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step1').style.display = 'flex';
  }


</script>


<script>
// da etapa 1 (proveniencia)
     function mostrarOutro(select) {
        const outroDiv = document.getElementById('outroProvenienciaDiv');
        outroDiv.style.display = select.value === 'Outro' ? 'block' : 'none';
    }

</script>´

{{-- etapa 2 Apreençao (Modal e a logica) --}}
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
          <ul id="itensModalMercadorias" class="list-group"></ul>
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
    let avaliacao = document.getElementById('avaliacaoMercadoria').value;

  if(tipo === ''){
    alert('Escolha o tipo da mercadoria.');
    return;
  }

  if(tipo === 'Outro' && outroTipo === ''){
    alert('Informe o tipo se for Outro.');
    return;
  }



  mercadorias.push({
    tipo: (tipo === 'Outro' ? outroTipo : tipo),
    quantidade,

    avaliacao
  });

  atualizarListaMercadorias();
}

function atualizarListaMercadorias(){
  let lista = document.getElementById('listaMercadorias');
  lista.innerHTML = "";
  mercadorias.forEach((item, index) => {
    lista.innerHTML += `<li class="list-group-item d-flex justify-content-between align-items-center">
      ${item.tipo} | Qtde: ${item.quantidade} | Avaliação: ${item.avaliacao}
      <button class="btn btn-sm btn-danger" onclick="removerMercadoria(${index})">
        <i class="bi bi-trash"></i>
      </button>
    </li>`;
  });

  // atualiza também no modal
  document.getElementById('itensModalMercadorias').innerHTML = lista.innerHTML;
  document.getElementById('inputMercadorias').value = JSON.stringify(mercadorias);
}

function removerMercadoria(index){
  mercadorias.splice(index, 1);
  atualizarListaMercadorias();
}

// Garante que o formulário vai com os dados
document.querySelector('form').addEventListener('submit', function(){
  document.getElementById('inputMercadorias').value = JSON.stringify(mercadorias);
  document.getElementById('inputAcompanhantes').value = JSON.stringify(acompanhantes);
});
</script>


{{-- --}}
{{--------------Outro meios-------------------}}
<script>
  function mostrarOutroCampo() {
    const select = document.getElementById("meio_transporte");
    const campoOutro = document.getElementById("campoOutro");

    if (select.value === "outro") {
      campoOutro.style.display = "block";
    } else {
      campoOutro.style.display = "none";
      document.getElementById("outroMeio").value = "";
    }
  }
</script>
<!-- Outra Instituição -->
<script>
  function verificarOutro(){
  let select = document.getElementById('instituicaoSelect');
  let divOutro = document.getElementById('divOutroInstituicao');
  divOutro.style.display = (select.value === 'Outro') ? 'block' : 'none';
}
</script>

@endsection
