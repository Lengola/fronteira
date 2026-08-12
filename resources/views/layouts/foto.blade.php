
  <style>
    .upload-area {
      border: 2px dashed #ccc;
      border-radius: 10px;
      padding: 30px;
      text-align: center;
      cursor: pointer;
      transition: 0.3s;
      background-color: #f9f9f9;
      max-width: 400px;
      margin: 30px auto;
    }

    .upload-area:hover {
      background-color: #f0f0f0;
      border-color: #888;
    }

    .upload-area img {
      width: 100%;
      max-width: 300px;
      height: 200px;
      object-fit: contain; /* Garante que a imagem apareça por completo */
      margin-top: 15px;
      border-radius: 10px;
      background-color: #fff;
      display: none;
    }

    #fileInput {
      display: none;
    }

    .upload-text {
      color: #555;
      font-size: 16px;
    }
  </style>
</head>
<body>
{{-- ---------
  <div class="upload-area" id="uploadArea">
    <p class="upload-text">Clique ou arraste uma imagem aqui</p>
    <img id="previewImage" alt="Pré-visualização da Imagem">
    <input type="file" id="fileInput" name="image" accept="image/*">
  </div>
--}}@yield('foto')
  <script>
    const uploadArea = document.getElementById("uploadArea");
    const fileInput = document.getElementById("fileInput");
    const previewImage = document.getElementById("previewImage");

    // Clique para abrir seletor
    uploadArea.addEventListener("click", () => fileInput.click());

    // Arrastar e soltar
    uploadArea.addEventListener("dragover", (e) => {
      e.preventDefault();
      uploadArea.style.backgroundColor = "#eee";
    });

    uploadArea.addEventListener("dragleave", () => {
      uploadArea.style.backgroundColor = "#f9f9f9";
    });

    uploadArea.addEventListener("drop", (e) => {
      e.preventDefault();
      uploadArea.style.backgroundColor = "#f9f9f9";
      const file = e.dataTransfer.files[0];
      preview(file);
    });

    // Seleção direta
    fileInput.addEventListener("change", () => {
      const file = fileInput.files[0];
      preview(file);
    });

    // Mostrar imagem
    function preview(file) {
      if (file && file.type.startsWith("image/")) {
        const reader = new FileReader();
        reader.onload = () => {
          previewImage.src = reader.result;
          previewImage.style.display = "block";
        };
        reader.readAsDataURL(file);
      } else {
        alert("Por favor selecione uma imagem válida.");
      }
    }
  </script>
