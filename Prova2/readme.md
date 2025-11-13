Nome: Giovanni Fernandes Bertocco Email: giovannifbertocco@gmail.com

GitHub ID: Gbertocco R.A.: 2650832413014

Aprensentação do trabalho: Apresentação do Projeto

Avaliação P2.
Com ideia de implementação de P2, levem em consideração tudo o que vimos com PHP, 
desenvolvam uma tela de Login que incorpore funcionalidades essenciais de autenticação de 
usuários, recuperação de senha e um sistema de notificação de acesso.
1. Requisitos Obrigatórios da Interface (Front-end)
A interface deve ser intuitiva e conter os seguintes elementos:
• Formulário de Login:
o Campo para Usuário (ou E-mail).
o Campo para Senha.
o Botão "Entrar" (Submit).
o Link "Esqueci a Senha".
• Página/Formulário de "Esqueci a Senha":
o Campo para E-mail de Cadastro.
o Botão "Recuperar Senha".
2. Requisitos Obrigatórios da Lógica (Back-end - PHP)
• Funcionalidade de Login
o O script PHP deverá receber e processar os dados do formulário de login.
o Em caso de sucesso, deve simular o redirecionamento para uma "Página 
Restrita".
o Notificação de Acesso (Requisito Específico):
▪ Toda e qualquer vez que o login for bem-sucedido (após a 
validação de usuário e senha), o sistema deve enviar uma 
notificação por e-mail para o endereço: 
marcos.sousa12@fatec.sp.gov.br.
▪ A notificação deve ter um assunto claro (ex: "Acesso bemsucedido ao Sistema") e informar a data e hora do acesso.
• Funcionalidade de "Esqueci a Senha"
o Ao clicar no link "Esqueci a Senha", o usuário deve ser direcionado para 
o formulário de recuperação.
o O script PHP deverá receber e processar o e-mail informado:
▪ Deve-se simular a validação da existência do e-mail pode ser 
mocado no código, como fizemos em aula, pois ainda não temos 
banco de dados.
▪ Se o e-mail for válido, o sistema deve enviar um e-mail para este 
endereço.
• Conteúdo do E-mail de Recuperação (Requisito Específico):
o O corpo do e-mail deverá informar que a senha do usuário foi resetada.
o A nova senha temporária a ser enviada é: Fatec2025SI.
