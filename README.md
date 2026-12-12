# 🎌 Mundo dos Animes

**Última atualização:** 12 de dezembro de 2026

<div style="display: flex; justify-content: center; align-items: center;">
    <img src="./html/imagens/anime.gif" alt="Demonstração do projeto Mundo dos Animes" width="800" />
</div>

## 📌 Sobre o projeto

O projeto **Mundo dos Animes** é uma aplicação web dinâmica sobre o universo dos animes, desenvolvida em **PHP** com sistema de login, cadastro de usuários e busca de animes através de uma **API externa**. Foi um dos primeiros projetos que comecei a desenvolver durante a **faculdade**, sendo meu primeiro contato mais aprofundado com programação back-end, comunicação entre cliente e servidor e consumo de APIs.

Diferente dos meus projetos anteriores, que eram páginas estáticas feitas apenas com HTML e CSS, este projeto **precisa de um servidor para funcionar**. Por isso, ele é executado localmente com o **XAMPP**, utilizando o **Apache** (iniciado pelo painel de controle do XAMPP) para interpretar os arquivos PHP.

Hoje, com mais conhecimento, consigo enxergar várias falhas e pontos de melhoria no projeto KKSKKSKSKKSKSKKSKSKKSKSKK. Mesmo assim, tenho um carinho especial por ele: foi meu primeiro contato com uma tecnologia nova, desenvolvido em colaboração com um amigo da faculdade e sobre um tema de que gosto muito. Mesmo a API retornando as sinopses em inglês, foi muito prazeroso viver essa primeira experiência com back-end e consumo de APIs.

A aplicação possui as seguintes funcionalidades:

- **Login:** tela inicial onde o usuário informa login e senha, que são validados no servidor com PHP. Em caso de erro, uma mensagem é exibida na própria tela.
- **Página inicial (Home):** menu principal com vídeo de fundo e acesso rápido a todas as seções do site.
- **Busca de animes (API):** o usuário digita o nome de um anime e o sistema retorna título, imagem do pôster e sinopse, consumindo a [Kitsu API](https://kitsu.docs.apiary.io/).
- **Gêneros de animes:** página com a explicação de diversos gêneros (Shounen, Shoujo, Seinen, Josei, Mecha, Isekai, Slice of Life, Fantasy, Horror e Comedy), com exemplos de cada um.
- **Onde assistir:** lista de links externos para plataformas de streaming, como Crunchyroll, Netflix e Amazon Prime Video.
- **Cadastro de usuários (CRUD):** listagem, criação, edição e exclusão de usuários, com os dados armazenados em um arquivo **JSON**.
- **Quem somos:** página de apresentação dos integrantes do projeto.

### 🔄 Como funciona a busca de animes

A busca utiliza **JavaScript (Fetch API)** no front-end para enviar o nome do anime, via `POST`, para o arquivo `procuraAnime.php`. O PHP, por sua vez, faz uma requisição **cURL** à Kitsu API, trata a resposta e devolve ao navegador apenas os dados necessários (título, imagem e sinopse) em formato JSON. O JavaScript então monta os resultados dinamicamente na tela, sem precisar recarregar a página.

### 🗂️ Estrutura do projeto

```
Anime/
├── index.php              # Ponto de entrada (carrega a tela de login)
├── dados/
│   └── usuarios.json      # "Banco de dados" dos usuários (arquivo JSON)
├── html/                  # Páginas do site e imagens
│   ├── menu.html          # Tela de login
│   ├── home.html          # Página inicial
│   ├── buscaAnime.html    # Busca de animes (consome a API via PHP)
│   ├── generosAnimes.html # Gêneros de animes
│   ├── sites.html         # Links para sites de streaming
│   ├── info.html          # Quem somos
│   ├── usuario.html       # Formulário de cadastro/edição
│   └── imagens/
└── php/                   # Lógica do servidor
    ├── config.php         # Caminhos de configuração
    ├── menu.php           # Validação do login
    ├── cadastro.php       # Listagem de usuários
    ├── crud.php           # Monta o formulário (novo/editar)
    ├── create.php         # Cria usuário
    ├── update.php         # Atualiza usuário
    ├── delete.php         # Exclui usuário
    └── procuraAnime.php   # Consumo da Kitsu API (cURL)
```

## 🛠️ Tecnologias utilizadas

- HTML5
- CSS3
- JavaScript (Fetch API)
- PHP
- JSON (armazenamento dos dados)
- cURL
- [Kitsu API](https://kitsu.docs.apiary.io/)
- XAMPP (Apache)

## 📚 O que aprendi

- **PHP:** primeiros passos com programação back-end, incluindo `include`, variáveis, funções, estruturas de repetição e condicionais.
- **Formulários e requisições HTTP:** envio de dados com os métodos `GET` e `POST` e leitura dos valores no servidor com `$_REQUEST` e `$_POST`.
- **CRUD:** implementação das operações de criar, ler, atualizar e excluir usuários.
- **Manipulação de arquivos JSON:** uso de `file_get_contents`, `file_put_contents`, `json_encode` e `json_decode` para armazenar e recuperar dados sem banco de dados.
- **Autenticação básica:** validação de login e senha no servidor e feedback de erro ao usuário.
- **Templates simples:** substituição de marcadores (como `#nome` e `#mensagem`) nos arquivos HTML com `str_replace`, reaproveitando o mesmo formulário para cadastro e edição.
- **Consumo de API:** requisição a uma API externa com cURL, tratamento da resposta JSON e retorno dos dados ao front-end.
- **JavaScript assíncrono:** uso de `fetch` e `Promises` para atualizar a página sem recarregá-la.
- **Ambiente de desenvolvimento local:** configuração e uso do XAMPP, do painel de controle e do servidor Apache.
- **HTML e CSS:** construção de interfaces com Flexbox, vídeo de fundo, efeitos de hover e transições.
- **Trabalho em equipe:** projeto desenvolvido em dupla, com divisão de tarefas.

## 🚀 Como executar o projeto

### ✅ Pré-requisitos

- [XAMPP](https://www.apachefriends.org/pt_br/index.html) instalado (inclui o Apache e o PHP).
- Conexão com a internet (necessária para a busca de animes, que consulta a Kitsu API).
- Um navegador atualizado (Chrome, Edge, Firefox etc.).

### 📥 Passo a passo

**1. Baixe o projeto**

Clone o repositório com o Git:

```bash
git clone https://github.com/Fernando-Ssousa/Anime.git
```

Ou clique em **Code → Download ZIP** no GitHub e extraia o arquivo.

> 💡 Confira se o nome da pasta final é exatamente **`Anime`**, pois ele fará parte do endereço de acesso.

**2. Copie a pasta para o `htdocs` do XAMPP**

Mova a pasta `Anime` para dentro do diretório `htdocs` do XAMPP:

| Sistema | Caminho padrão |
|---|---|
| Windows | `C:\xampp\htdocs\Anime` |
| Linux | `/opt/lampp/htdocs/Anime` |
| macOS | `/Applications/XAMPP/htdocs/Anime` |

**3. Inicie o Apache pelo painel de controle**

1. Abra o **XAMPP Control Panel**.
2. Clique em **Start** ao lado de **Apache**.
3. Aguarde o nome do módulo ficar com fundo **verde**.

> Não é necessário iniciar o MySQL, pois o projeto não utiliza banco de dados.

**4. Verifique o arquivo de usuários**

O projeto guarda os usuários no arquivo `dados/usuarios.json`. Como esse arquivo está no `.gitignore` (para não subir dados pessoais), ele **pode não existir** se você clonou o repositório.

Se a pasta `dados` ou o arquivo não existir, crie-os:

1. Crie a pasta `dados` dentro de `Anime`.
2. Dentro dela, crie o arquivo `usuarios.json` contendo apenas:

```json
[]
```

**5. Acesse o projeto no navegador**

Digite no navegador:

```
http://localhost/Anime/
```

**6. Crie seu primeiro usuário**

Como a lista de usuários começa vazia, ainda não há login válido. Para cadastrar o primeiro usuário, acesse diretamente:

```
http://localhost/Anime/php/cadastro.php
```

Clique em **Novo Usuário**, preencha os dados e salve. Depois volte para `http://localhost/Anime/` e entre com o login e a senha cadastrados.

### ⚠️ Possíveis problemas

- **A página mostra o código PHP ou baixa o arquivo:** o projeto foi aberto direto pelo arquivo (`file:///...`). Acesse sempre por `http://localhost/Anime/`, com o Apache em execução.
- **O Apache não inicia (porta 80 em uso):** outro programa, como o Skype ou o IIS, pode estar usando a porta. Feche-o ou altere a porta do Apache em **Config → httpd.conf** (ex.: `Listen 8080`) e acesse por `http://localhost:8080/Anime/`.
- **Erro de `file_get_contents` ou tela em branco no login/cadastro:** o arquivo `dados/usuarios.json` não existe. Veja o passo 4.
- **A busca de animes não retorna resultados:** verifique a conexão com a internet. Se aparecer um erro de certificado SSL, confira se a extensão `curl` está habilitada (`extension=curl` no arquivo `php.ini`, acessível em **Config** no painel do XAMPP) e reinicie o Apache.
- **As alterações no código não aparecem:** limpe o cache do navegador com `Ctrl + F5`.

## ⚠️ Observações

Este é um projeto de **estudo**, criado com fins educacionais. Por isso, algumas escolhas foram feitas para simplificar o aprendizado e **não são recomendadas para produção**, como:

- Armazenamento de usuários em arquivo JSON, em vez de um banco de dados.
- Senhas salvas em texto puro, sem criptografia (`password_hash`).
- Ausência de controle de sessão para proteger as páginas internas.

Esses pontos são boas oportunidades de melhoria em versões futuras, como a migração para **MySQL**, o uso de **sessões PHP** e o **hash de senhas**.

## 👥 Autores

- **Fernando dos Santos Sousa** — [GitHub](https://github.com/Fernando-Ssousa)
- **Arthur Fernandes Pereira** — [GitHub](https://github.com/yofernandesz)

## 📄 Licença

Este projeto está licenciado sob a licença MIT. Consulte o arquivo [LICENSE](./LICENSE) para mais detalhes.
