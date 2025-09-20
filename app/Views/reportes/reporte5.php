<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Superhéroes</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 2rem;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        #search_term {
            flex-grow: 1;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        #search_button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #search_button:hover {
            background-color: #0056b3;
        }

        .results-table {
            width: 100%;
            border-collapse: collapse;
        }

        .results-table th,
        .results-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        .results-table th {
            background-color: #f2f2f2;
        }

        .results-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .pdf-button {
            padding: 5px 10px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Buscador de Superhéroes</h1>
        <div class="search-form">
            <input type="text" id="search_term" placeholder="Escribe el nombre del héroe (mínimo 3 caracteres)">
            <button id="search_button">Buscar</button>
        </div>
        <table class="results-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Nombre Completo</th>
                    <th>Editorial</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="results_body">
            </tbody>
        </table>
    </div>

    <script>
        const searchTermInput = document.getElementById('search_term');
        const searchButton = document.getElementById('search_button');
        const resultsBody = document.getElementById('results_body');

        function search() {
            const term = searchTermInput.value;

            if (term.length < 3) {
                resultsBody.innerHTML = '<tr><td colspan="4">Por favor, ingresa al menos 3 caracteres.</td></tr>';
                return;
            }

            fetch(`/reportes/buscar_heroe?term=${term}`)
                .then(response => response.json())
                .then(data => {
                    resultsBody.innerHTML = '';
                    if (data.length === 0) {
                        resultsBody.innerHTML = '<tr><td colspan="4">No se encontraron resultados.</td></tr>';
                    } else {
                        data.forEach(hero => {
                            const row = `
                                <tr>
                                    <td>${hero.superhero_name}</td>
                                    <td>${hero.full_name}</td>
                                    <td>${hero.publisher_name}</td>
                                    <td><a href="/reportes/generar_pdf_poderes/${hero.id}" target="_blank" class="pdf-button">Ver Poderes</a></td>
                                </tr>
                            `;
                            resultsBody.innerHTML += row;
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    resultsBody.innerHTML = '<tr><td colspan="4">Ocurrió un error en la búsqueda.</td></tr>';
                });
        }

        searchButton.addEventListener('click', search);
        searchTermInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                search();
            }
        });
    </script>
</body>

</html>