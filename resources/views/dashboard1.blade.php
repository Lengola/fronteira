<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <x-welcome />
            </div>
        </div>
    </div>
</x-app-layout>
<style>
  /* CSS */
.image-upload-box {
  border: 2px dashed #007bff;
  border-radius: 16px;
  padding: 30px;
  text-align: center;
  position: relative;
  background-color: #f8f9fa;
  cursor: pointer;
  transition: border-color 0.3s;
}

.image-upload-box:hover {
  border-color: #0056b3;
  background-color: #eef5ff;
}

.image-upload-box .icon {
  font-size: 48px;
  color: #007bff;
  margin-bottom: 10px;
}

.image-upload-box p {
  margin: 0;
  font-weight: 500;
  color: #333;
}

.image-upload-box span {
  font-size: 12px;
  color: #6c757d;
}

.preview img {
  margin-top: 20px;
  max-width: 100%;
  max-height: 300px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}


</style>

<script>
  // JS
const uploadArea = document.getElementById("upload-area");
const fileInput = document.getElementById("file-input");
const imagePreview = document.getElementById("image-preview");

uploadArea.addEventListener("click", () => fileInput.click());

uploadArea.addEventListener("dragover", (e) => {
  e.preventDefault();
  uploadArea.style.borderColor = "#28a745";
});

uploadArea.addEventListener("dragleave", () => {
  uploadArea.style.borderColor = "#007bff";
});

uploadArea.addEventListener("drop", (e) => {
  e.preventDefault();
  fileInput.files = e.dataTransfer.files;
  previewImage(fileInput.files[0]);
});

fileInput.addEventListener("change", () => {
  if (fileInput.files.length > 0) {
    previewImage(fileInput.files[0]);
  }
});

function previewImage(file) {
  const reader = new FileReader();
  reader.onload = function (e) {
    imagePreview.src = e.target.result;
    imagePreview.style.display = "block";
  };
  reader.readAsDataURL(file);
}

</script>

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



            <!-- Modal de Acompanhantes -->
<div class="modal fade" id="modalAcompanhantes" tabindex="-1" aria-labelledby="modalAcompanhantesLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAcompanhantesLabel">Adicionar Acompanhante</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">

        <div class="mb-3">
          <label class="form-label">Tipo</label><br>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" id="tipoCrianca" name="tipo" value="crianca">
            <label class="form-check-label" for="tipoCrianca">Criança</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" id="tipoAdulto" name="tipo" value="adulto">
            <label class="form-check-label" for="tipoAdulto">Adulto</label>
          </div>
        </div>

        <div class="mb-3">
          <label for="quantidadeModal" class="form-label">Quantidade</label>
          <input type="number" class="form-control" id="quantidadeModal">
        </div>

        <div class="mb-3">
          <label for="idadeModal" class="form-label">Idade</label>
          <input type="number" class="form-control" id="idadeModal">
        </div>

        <div class="mb-3">
          <label for="familiarModal" class="form-label">Grau de Parentesco</label>
          <input type="text" class="form-control" id="familiarModal">
        </div>

        <div class="mt-3">
          <h6>Acompanhantes Temporários:</h6>
          <ul id="itensModal" class="list-group"></ul>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" onclick="adicionarAcompanhante()" class="btn btn-primary">Adicionar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>
<!----------- end modal ------->

<!--------- Formulario form ----->hhhhhhhhhhhhhhhhhh
            <form class="row g-3 needs-validation" id="multiStepForm" novalidate method="POST" action="{{ route('movimentos.store') }}">
              @csrf
              <div class="image-upload-box" id="upload-area">
  <input type="file" id="file-input" accept="image/*" hidden />
  <div class="upload-instructions">
    <i class="bi bi-cloud-arrow-up-fill icon"></i>
    <p><strong>Arraste uma imagem aqui</strong> ou clique para selecionar</p>
    <span>Formatos suportados: JPG, PNG, JPEG</span>
  </div>
  <div class="preview" id="preview-container">
    <img id="image-preview" src="#" alt="Pré-visualização" style="display: none;" />
  </div>
</div>
              {{---------------- Etapa 1 --------------------------}}
              <div id="step1">
                {{--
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
                  <label for="genero" class="form-label">Gênero</label>
                  <select class="form-select" id="genero" name="genero" required>
                    <option selected disabled value="">Escolha...</option>
                    <option @if(old('genero') == 'Masculino') selected @endif>Masculino</option>
                    <option @if(old('genero') == 'Feminino') selected @endif>Feminino</option>
                  </select>
                </div>--}}

                <div class="d-flex justify-content-end mt-3">
                  <button type="button" class="btn btn-primary" id="nextStep">Próximo</button>
                </div>

              </div>{{-- etapa 1--}}



              {{-- Etapa 2 --}}
              <div id="step2" style="display: none;">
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

                {{-- Botões --}}
                <div class="d-flex justify-content-between mt-3">
                  <button type="button" class="btn btn-secondary" id="prevStep">Anterior</button>
                  <button class="btn btn-success" type="submit"><i class="bi bi-save"></i> Cadastrar</button>
                </div>
              </div>

               

              <input type="hidden" name="acompanhantes" id="inputAcompanhantes">
            </form>
            <p></p>
            <!-- processo------>
             <div class="progress mb-3">
            <div class="progress-bar" id="progressBar" role="progressbar" style="width: 50%;">teste</div>
            </div>
            <!--------------------->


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
<!--------- Formulario form ----->

{{--   ende elementos de manipulacao do modal (adicionar, eliminar, actualizar)--}}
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
// ende elementos de manipulacao do modal (adicionar, eliminar, actualizar)
// Etapas
document.getElementById('nextStep').addEventListener('click', () => {
  document.getElementById('step1').style.display = 'none';
  document.getElementById('step2').style.display = 'block';
});

document.getElementById('prevStep').addEventListener('click', () => {
  document.getElementById('step2').style.display = 'none';
  document.getElementById('step1').style.display = 'block';
});
</script>


<!------ Processo--------->
<script>
    document.getElementById('nextStep').addEventListener('click', () => {
  document.getElementById('step1').style.display = 'none';
  document.getElementById('step2').style.display = 'block';
  document.getElementById('progressBar').style.width = '100%';
});

document.getElementById('prevStep').addEventListener('click', () => {
  document.getElementById('step2').style.display = 'none';
  document.getElementById('step1').style.display = 'block';
  document.getElementById('progressBar').style.width = '50%';
});

</script>
<!------------------------>


@endsection
