@extends('layouts.app')

@section('content')
<div class="container py-4">

    <!-- Header -->
    <div class="text-center mb-4 fade-in">
        <h1 class="display-6 fw-bold">
            <i class="bi bi-search me-2 text-primary"></i>Consulta de CEP
        </h1>
        <p class="text-secondary mb-0">Busque endereços por CEP ou encontre o CEP pelo endereço — restrito ao Brasil</p>
    </div>

    <div class="row g-4">

        <!-- Coluna Esquerda: Formulários + Resultado -->
        <div class="col-lg-5">

            <!-- Card de Busca -->
            <div class="card glass-card border-0 mb-4 fade-in">
                <div class="card-body p-4">

                    <!-- Tabs -->
                    <ul class="nav nav-pills nav-fill mb-4" id="searchTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-cep" data-bs-toggle="pill"
                                    data-bs-target="#panel-cep" type="button" role="tab"
                                    aria-controls="panel-cep" aria-selected="true">
                                <i class="bi bi-hash me-1"></i>Buscar por CEP
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-endereco" data-bs-toggle="pill"
                                    data-bs-target="#panel-endereco" type="button" role="tab"
                                    aria-controls="panel-endereco" aria-selected="false">
                                <i class="bi bi-signpost-2 me-1"></i>Buscar por Endereço
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="searchTabContent">

                        <!-- Busca por CEP -->
                        <div class="tab-pane fade show active" id="panel-cep" role="tabpanel" aria-labelledby="tab-cep">
                            <form id="form-buscar-cep" novalidate>
                                <div class="mb-3">
                                    <label for="input-cep" class="form-label fw-medium">
                                        <i class="bi bi-mailbox me-1"></i>CEP
                                    </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control form-control-lg"
                                               id="input-cep" placeholder="00000-000"
                                               maxlength="9" autocomplete="off" inputmode="numeric">
                                        <button class="btn btn-primary btn-lg px-4" type="submit" id="btn-buscar-cep">
                                            <i class="bi bi-search me-1"></i>Buscar
                                        </button>
                                    </div>
                                    <div class="invalid-feedback" id="feedback-cep"></div>
                                </div>
                            </form>
                        </div>

                        <!-- Busca por Endereço -->
                        <div class="tab-pane fade" id="panel-endereco" role="tabpanel" aria-labelledby="tab-endereco">
                            <form id="form-buscar-endereco" novalidate>
                                <div class="mb-3">
                                    <label for="input-uf" class="form-label fw-medium">
                                        <i class="bi bi-map me-1"></i>Estado (UF)
                                    </label>
                                    <select class="form-select" id="input-uf">
                                        <option value="">Selecione o estado...</option>
                                        <option value="AC">AC - Acre</option>
                                        <option value="AL">AL - Alagoas</option>
                                        <option value="AP">AP - Amapá</option>
                                        <option value="AM">AM - Amazonas</option>
                                        <option value="BA">BA - Bahia</option>
                                        <option value="CE">CE - Ceará</option>
                                        <option value="DF">DF - Distrito Federal</option>
                                        <option value="ES">ES - Espírito Santo</option>
                                        <option value="GO">GO - Goiás</option>
                                        <option value="MA">MA - Maranhão</option>
                                        <option value="MT">MT - Mato Grosso</option>
                                        <option value="MS">MS - Mato Grosso do Sul</option>
                                        <option value="MG">MG - Minas Gerais</option>
                                        <option value="PA">PA - Pará</option>
                                        <option value="PB">PB - Paraíba</option>
                                        <option value="PR">PR - Paraná</option>
                                        <option value="PE">PE - Pernambuco</option>
                                        <option value="PI">PI - Piauí</option>
                                        <option value="RJ">RJ - Rio de Janeiro</option>
                                        <option value="RN">RN - Rio Grande do Norte</option>
                                        <option value="RS">RS - Rio Grande do Sul</option>
                                        <option value="RO">RO - Rondônia</option>
                                        <option value="RR">RR - Roraima</option>
                                        <option value="SC">SC - Santa Catarina</option>
                                        <option value="SP">SP - São Paulo</option>
                                        <option value="SE">SE - Sergipe</option>
                                        <option value="TO">TO - Tocantins</option>
                                    </select>
                                    <div class="invalid-feedback" id="feedback-uf"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="input-cidade" class="form-label fw-medium">
                                        <i class="bi bi-buildings me-1"></i>Cidade
                                    </label>
                                    <input type="text" class="form-control" id="input-cidade"
                                           placeholder="Ex: São Paulo" autocomplete="off">
                                    <div class="invalid-feedback" id="feedback-cidade"></div>
                                </div>
                                <div class="mb-3">
                                    <label for="input-logradouro" class="form-label fw-medium">
                                        <i class="bi bi-signpost me-1"></i>Logradouro
                                    </label>
                                    <input type="text" class="form-control" id="input-logradouro"
                                           placeholder="Ex: Avenida Paulista" autocomplete="off">
                                    <div class="invalid-feedback" id="feedback-logradouro"></div>
                                </div>
                                <button class="btn btn-primary w-100 btn-lg" type="submit" id="btn-buscar-endereco">
                                    <i class="bi bi-search me-1"></i>Buscar CEP
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card de Resultado -->
            <div class="card glass-card border-0 fade-in d-none" id="card-resultado">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-pin-map-fill me-2 text-success"></i>Resultado
                        </h5>
                        <span class="badge" id="badge-source"></span>
                    </div>

                    <!-- Resultado único (busca por CEP) -->
                    <div id="resultado-unico" class="d-none">
                        <div class="row g-2">
                            <div class="col-5">
                                <div class="result-field">
                                    <small class="text-secondary">CEP</small>
                                    <p class="mb-0 fw-semibold" id="res-cep">—</p>
                                </div>
                            </div>
                            <div class="col-7">
                                <div class="result-field">
                                    <small class="text-secondary">UF</small>
                                    <p class="mb-0 fw-semibold" id="res-uf">—</p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="result-field">
                                    <small class="text-secondary">Logradouro</small>
                                    <p class="mb-0 fw-semibold" id="res-logradouro">—</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="result-field">
                                    <small class="text-secondary">Bairro</small>
                                    <p class="mb-0 fw-semibold" id="res-bairro">—</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="result-field">
                                    <small class="text-secondary">Cidade</small>
                                    <p class="mb-0 fw-semibold" id="res-cidade">—</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="result-field">
                                    <small class="text-secondary">DDD</small>
                                    <p class="mb-0 fw-semibold" id="res-ddd">—</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="result-field">
                                    <small class="text-secondary">IBGE</small>
                                    <p class="mb-0 fw-semibold" id="res-ibge">—</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lista de resultados (busca por endereço) -->
                    <div id="resultado-lista" class="d-none">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>CEP</th>
                                        <th>Logradouro</th>
                                        <th>Bairro</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="tabela-resultados"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Resultado do clique no mapa -->
                    <div id="resultado-mapa" class="d-none">
                        <div class="row g-2">
                            <div class="col-12">
                                <div class="result-field">
                                    <small class="text-secondary">Endereço</small>
                                    <p class="mb-0 fw-semibold" id="res-mapa-endereco">—</p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="result-field">
                                    <small class="text-secondary">CEP</small>
                                    <p class="mb-0 fw-semibold" id="res-mapa-cep">—</p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="result-field">
                                    <small class="text-secondary">Latitude</small>
                                    <p class="mb-0 fw-semibold" id="res-mapa-lat">—</p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="result-field">
                                    <small class="text-secondary">Longitude</small>
                                    <p class="mb-0 fw-semibold" id="res-mapa-lon">—</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Coluna Direita: Mapa -->
        <div class="col-lg-7">
            <div class="card glass-card border-0 fade-in" id="card-mapa">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0 text-secondary">
                            <i class="bi bi-map me-1"></i>Mapa Interativo
                        </h6>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-secondary fst-italic d-none d-md-inline">Clique no mapa para buscar endereço</small>
                            <button class="btn btn-sm btn-outline-light d-flex align-items-center gap-1" id="btn-toggle-map-theme" title="Alternar tema do mapa">
                                <i class="bi bi-sun-fill" id="icon-map-theme"></i>
                                <span class="d-none d-sm-inline" id="label-map-theme">Mapa Claro</span>
                            </button>
                        </div>
                    </div>
                    <div id="map" class="rounded-3 overflow-hidden"></div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Loading overlay -->
<div id="loading-overlay" class="d-none">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Carregando...</span>
    </div>
    <p class="text-light mt-3 fw-medium">Consultando...</p>
</div>

<!-- Toast de erro -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="toast-error" class="toast align-items-center text-bg-danger border-0" role="alert"
         aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toast-message">
                <i class="bi bi-exclamation-triangle me-1"></i>
                <span id="toast-text"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Fechar"></button>
        </div>
    </div>
</div>

<!-- Toast de sucesso -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1056;">
    <div id="toast-success" class="toast align-items-center text-bg-success border-0" role="alert"
         aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle me-1"></i>
                <span id="toast-success-text"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Fechar"></button>
        </div>
    </div>
</div>
@endsection
