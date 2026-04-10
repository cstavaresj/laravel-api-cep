# 🔍 Consulta CEP Brasil — Desafio DIO (Modernizado)

Este projeto é uma versão modernizada e aprimorada do desafio prático **"Construindo uma Aplicação MVC com Laravel para Consulta de CEP"** da [DIO (Digital Innovation One)](https://www.dio.me/projects/construindo-uma-aplicacao-mvc-com-laravel-7-para-consulta-de-cep).

A aplicação permite a consulta de endereços brasileiros através do CEP ou a busca do CEP através de um endereço completo, contando com integração de mapa interativo e geocodificação em tempo real.

## 📸 Screenshots

### 1. Interface Principal
![Preview Layout](public/screenshots/print1.png)

### 2. Busca por CEP
![Busca CEP](public/screenshots/print2.png)

### 3. Busca por Endereço
![Busca Endereço](public/screenshots/print3.png)

## 🚀 Diferenças e Evolução (Laravel 7 vs. Laravel 13)

Embora inspirado no projeto original da DIO que utilizava o Laravel 7 e Persistência em Banco de Dados MySQL, esta versão foi reconstruída do zero utilizando as tecnologias mais recentes e paradigmas modernos de desenvolvimento web:

| Característica | Projeto Original (DIO) | Esta Versão (Modernizada) |
| :--- | :--- | :--- |
| **Framework** | Laravel 7 | **Laravel 13** (Versão estável mais recente) |
| **PHP** | Versão 7.x | **PHP 8.5** |
| **Banco de Dados** | MySQL (Salvava consultas) | **Sem Banco de Dados** (Usa Cache em Arquivo para performance) |
| **Interface** | Formulário Tradicional | **SPA Style** (Atualizações em tempo real via Fetch API) |
| **Visual** | Bootstrap antigo / Padrão | **Bootstrap 5.3 Dark Mode** com Glassmorphism |
| **Mapa** | Não possuía | **Mapa Interativo (Leaflet.js)** com modo Dark/Light |
| **Geocodificação** | Não possuía | **Reversa e Direta** via API Nominatim (OpenStreetMap) |

## 🛠️ Tecnologias Utilizadas

- **Backend:** [Laravel 13](https://laravel.com/) (PHP 8.5)
- **Frontend:** [Bootstrap 5.3](https://getbootstrap.com/) (Dark Mode Nativo)
- **Mapas:** [Leaflet.js](https://leafletjs.com/)
- **APIs de Dados:**
  - [ViaCEP](https://viacep.com.br/) — Consulta de dados de logradouro e CEP.
  - [Nominatim (OpenStreetMap)](https://nominatim.org/) — Conversão de endereços em coordenadas e vice-versa.
- **Ícones:** [Bootstrap Icons](https://icons.getbootstrap.com/)
- **Fontes:** Google Fonts (Inter)

## ✨ Funcionalidades

- **Busca por CEP:** Digite o CEP e veja o endereço completo instantaneamente.
- **Busca por Endereço:** Não sabe o CEP? Digite a UF, Cidade e Logradouro para listar os CEPs válidos.
- **Mapa Interativo:** Visualize a localização no mapa com marcadores customizados.
- **Geocodificação Reversa:** Clique em qualquer ponto do mapa do Brasil para descobrir o endereço e o CEP daquela região.
- **Sistema de Cache:** Consultas repetidas são carregadas instantaneamente do sistema de arquivos, reduzindo o consumo de APIs externas.
- **Toggle de Mapa:** Alterne entre o visual dark (estilizado) e o visual light (padrão) do mapa com um clique.

## 📦 Instalação e Uso

1. Certifique-se de ter o **PHP 8.3+** e **Composer** instalados.
2. Clone o repositório ou baixe os arquivos.
3. No terminal, dentro da pasta do projeto, execute:
   ```bash
   composer install
   ```
4. Configure seu arquivo `.env` (o projeto já vem pré-configurado para usar o driver de cache `file`).
5. Inicie o servidor:
   ```bash
   php artisan serve
   ```
6. Acesse `http://127.0.0.1:8000` no seu navegador.

---
*Projeto desenvolvido como um aprimoramento técnico e prático de arquitetura MVC e consumo de APIs REST.*
