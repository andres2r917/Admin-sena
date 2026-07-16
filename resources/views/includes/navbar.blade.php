<nav class="navbar navbar-expand navbar-dark" style="background-color: #2cb039;">
    <div class="container-fluid">
      <img src="https://www.sena.edu.co/Paginas/img/logo-sena-blanco.png" alt="logo_sena" width="50" height="50">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="{{ url('areas/create') }}">Area</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('trainingcenter/registrar') }}">Centros</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('computer/computador') }}">Computador</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('course/registro') }}">Cursos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ url('teacher/registro') }}">Instructores</a>
          </li>
          
          <!-- DROPDOWN DE APRENDICES CORREGIDO -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="aprendicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Aprendices
            </a>
            <ul class="dropdown-menu" aria-labelledby="aprendicesDropdown">
              <li><a class="dropdown-item" href="{{ url('aprendice/registro') }}">Registrar Aprendiz</a></li>
            </ul>
          </li>

          <!-- DROPDOWN GENERAL DE FORMULARIOS OPTIMIZADO -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Formularios
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ url('areas/create') }}">Area</a></li>
              <li><a class="dropdown-item" href="{{ url('trainingcenter/registrar') }}">trainingcenter</a></li>
              <li><a class="dropdown-item" href="{{ url('computer/computador') }}">Computer</a></li>
              <li><a class="dropdown-item" href="{{ url('course/registro') }}">Course</a></li>
              <li><a class="dropdown-item" href="{{ url('teacher/registro') }}">Teacher</a></li>
              <li><a class="dropdown-item" href="{{ url('aprendice/registro') }}">Aprendices</a></li>
            </ul>
          </li>
          
          <li class="nav-item">
            <a class="nav-link disabled" aria-disabled="true">Disabled</a>
          </li>
        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
          <button  style= "background-color: rgba(63, 188, 38, 0.829)" class="btn btn-outline-success" type="submit">buscar</button>
        </form>
      </div>
    </div>
</nav>