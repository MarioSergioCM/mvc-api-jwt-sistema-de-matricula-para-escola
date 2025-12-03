# API de Sistema de Matrículas (com Autenticação JWT)

API RESTful desenvolvida em PHP puro utilizando arquitetura MVC, padrões de projeto Singleton e Factory. O sistema possui autenticação segura via **JWT (JSON Web Token)**.

**URL Base:** `http://localhost/mvc/sistema-de-matriculas-para-escola-api`

---

## 🛠️ Instalação e Configuração

### 1. Dependências (Composer)
Este projeto utiliza a biblioteca `firebase/php-jwt` para segurança. Na pasta raiz do projeto.


## BANDO DE DADOS

CREATE TABLE alunos ( 
    cpf VARCHAR(11) NOT NULL, 
    nome VARCHAR(100)NOT NULL, 
    data_nascimento DATE NOT NULL, 
    email VARCHAR(100)NOT NULL, 
    endereco VARCHAR(255) NOT NULL, 
    senha VARCHAR(255) NOT NULL, 
    PRIMARY KEY (cpf) );


## Autenticação e segurança
A API utiliza tokens Bearer JWT.

Rotas Públicas: Logar, Listar, ListaAluno.

Rotas Privadas: Inserir, Alterar, AlterarCampo, Deletar.

Para acessar rotas privadas, você deve enviar o cabeçalho: Authorization: Bearer <SEU_TOKEN_AQUI>

## ENDPOINTS

1. Login (Gerar Token)------------------------------------------------------------------------
Autentica o usuário e retorna o token de acesso.

Rota: /login

Método: POST

Acesso: 🔓 Público

Body (JSON):

JSON

{
    "email": "ph@gmail.com",
    "senha": "123456789"
}
Resposta Sucesso:

JSON

{
    "erro": null,
    "dados": {
        "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
    }
}

----------------------------------------------------------------------------------------------
2. Listar Todos os Alunos
Rota: /alunos

Método: GET

Acesso: 🔓 Público

----------------------------------------------------------------------------------------------

3. Cadastrar Aluno
Cadastra um novo aluno (necessário estar logado). A senha é obrigatória.

Rota: /aluno

Método: POST

Acesso: 🔒 Privado (Requer Token)

Body (JSON):

JSON

{
    "cpf": "99988877766",
    "nome": "Nome",
    "data_nascimento": "2005-05-20",
    "email": "@gmail.com",
    "endereco": "Rua Nova, 500",
    "senha": "123456789"
}

-----------------------------------------------------------------------------------------------
4. Deletar Aluno
Remove um aluno do sistema.

Rota: /aluno

Método: DELETE

Parâmetro (URL): ?cpf=NUMERO_DO_CPF

Acesso: 🔒 Privado (Requer Token)

Body:
{
    "cpf": ""
}

------------------------------------------------------------------------------------------------

5. Alterar Dados (Completo - PUT)
Rota: /aluno

Método: PUT

Acesso: 🔒 Privado (Requer Token)

Body: JSON completo do aluno.

{
    "cpf": "",
    "nome": "",
    "data_nascimento": "",
    "email": "",
    "endereco": "",

}


------------------------------------------------------------------------------------------------

6. Alterar Campo (Parcial - PATCH)
Rota: /aluno

Método: PATCH

Acesso: 🔒 Privado (Requer Token)

Body (JSON):

JSON

{
    "cpf": "99988877766",
    "coluna": "email",
    "valor": "email.atualizado@teste.com"
}
--------------------------------------------------------------------------------------------------

7. Listar somente um aluno
Rota: /aluno

Método: GET

Acesso: 🔓 Público

Body:
{
    "cpf": ""
}