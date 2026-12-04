# Agenda Esportiva Maués

Aplicação web modular para consulta e solicitação de reservas de espaços esportivos. Tecnologias: PHP 8+, MySQL, HTML5, CSS3 e JavaScript puro. Não utiliza Laravel, React, Vue ou Angular.

## 1. Requisitos
- PHP 8.1 ou superior com extensões PDO e pdo_mysql.
- MySQL 8+ ou MariaDB compatível.
- Apache (XAMPP) ou servidor PHP embutido para desenvolvimento.

## 2. Instalação com XAMPP
1. Copie a pasta `sistema-agendamento` para `C:/xampp/htdocs/`.
2. Inicie Apache e MySQL no painel do XAMPP.
3. Abra `http://localhost/phpmyadmin`.
4. Importe `database/schema.sql`. O script cria o banco `agenda_esportiva` e três espaços demonstrativos.
5. Confira as credenciais em `config/database.php` (padrão XAMPP: usuário `root`, senha vazia).
6. Configure o DocumentRoot do Apache para a pasta `public` do projeto, ou use o servidor embutido conforme abaixo.


## 2.1. Trabalhar pelo VS Code (recomendado)

1. Instale o VS Code e o XAMPP.
2. Abra o VS Code e escolha **Arquivo > Abrir Pasta**. Selecione a pasta `sistema-agendamento` (a pasta que contém `public`, `config`, `core` e `modules`).
3. No XAMPP, inicie somente o serviço **MySQL**. O servidor PHP será iniciado pelo terminal integrado do VS Code.
4. Abra **Terminal > Novo Terminal** no VS Code e execute:

```bash
php -v
```

Se aparecer a versão do PHP, execute:

```bash
php -S localhost:8000 -t public
```

5. Acesse `http://localhost:8000` no navegador.
6. Para encerrar o servidor, volte ao terminal e pressione `Ctrl + C`.

**Atalho:** o projeto inclui uma tarefa chamada `Iniciar sistema (PHP)`. No VS Code, abra **Terminal > Executar Tarefa...** e selecione essa tarefa. Ela executa o mesmo comando acima.

**Se o comando `php` não for reconhecido:** o PHP do XAMPP precisa estar no PATH do Windows. Uma alternativa é executar diretamente no terminal (considerando a instalação padrão do XAMPP):

```powershell
C:\xampp\php\php.exe -S localhost:8000 -t public
```

Se o XAMPP estiver instalado em outro diretório, ajuste o caminho. O MySQL continua sendo iniciado pelo painel do XAMPP; o VS Code não substitui o banco de dados.

## 3. Executar para desenvolvimento
Na pasta raiz do projeto, execute:

```bash
php -S localhost:8000 -t public
```

Acesse `http://localhost:8000`. O PHP embutido serve apenas para desenvolvimento, não para produção.

## 4. Criar o primeiro administrador
Por segurança, o cadastro público sempre cria contas do tipo `cidadao`. Depois de cadastrar uma conta normalmente, execute no phpMyAdmin:

```sql
UPDATE usuarios SET tipo = 'administrador' WHERE email = 'seu-email@exemplo.com';
```

Saia e entre novamente para atualizar a sessão com a permissão de administrador.

## 5. Funcionalidades implementadas
- Cadastro de cidadãos, login e logout; senhas armazenadas com `password_hash`.
- Consulta de espaços ativos e detalhes.
- Cadastro, edição e ativação/desativação de espaços na área administrativa.
- Solicitação de reserva com validação de data, horário de funcionamento e sobreposição.
- Aprovação/recusa administrativa e cancelamento pelo cidadão.
- Bloqueio de períodos de indisponibilidade.
- Notificações internas no banco de dados.
- Painel administrativo e relatórios básicos.
- Consultas preparadas PDO, controle de sessão, autorização por perfil e token CSRF nos formulários POST.

## 6. Estrutura
- `config/`: configurações da aplicação e banco.
- `core/`: banco, autenticação, sessão, validação e roteador.
- `modules/`: módulos de usuários, espaços, reservas, disponibilidade, notificações, administração e relatórios.
- `shared/`: layouts e funções reutilizáveis.
- `public/`: ponto de entrada e ativos públicos.
- `database/`: esquema SQL.

## 7. Observações e próximos incrementos
- Os espaços inseridos no SQL são dados demonstrativos, não confirmação de instalações municipais reais.
- O bloqueio de disponibilidade está implementado; a tela de solicitação consulta os horários ocupados/bloqueados para a data escolhida. Um calendário mensal visual completo pode ser acrescentado em uma próxima versão.
- A tabela `historico_operacoes` já existe, mas o registro automático de todas as ações administrativas deve ser conectado antes de uso institucional.
- Upload de imagens, e-mail, recuperação de senha, edição completa de espaços pela interface, leitura de notificações e relatórios por período são incrementos posteriores.
- Para produção, configurar HTTPS, variáveis de ambiente, backups, política de privacidade, logs, limites de tentativas de login e revisão de segurança.
- O bloqueio transacional de reserva usa `SELECT ... FOR UPDATE` na linha do espaço; mantenha InnoDB e teste concorrência no ambiente de implantação.

## 8. Teste rápido
1. Cadastre um cidadão.
2. Promova a conta de teste a administrador usando o SQL acima.
3. Entre como administrador e cadastre/ative espaços, ou use os três exemplos.
4. Em outra sessão, cadastre um cidadão e solicite um horário.
5. Como administrador, aprove ou recuse a solicitação.
6. Como cidadão, confira o status em “Minha conta” e a notificação.
7. Tente solicitar um intervalo sobreposto para validar a regra de conflito.
