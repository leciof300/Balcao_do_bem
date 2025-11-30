<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';
 // importa a conexão

$response = ['success' => false, 'message' => 'Ocorreu um erro desconhecido.'];

// Verifica se veio via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo_necessidade = $_POST['tipo_necessidade'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $descricao = $_POST['descricao'] ?? '';

    if (!$tipo_necessidade || !$nome || !$email || !$telefone || !$descricao) {
        $response['message'] = 'Por favor, preencha todos os campos obrigatórios.';
        echo json_encode($response);
        exit;
    }

    // Texto da necessidade
    switch ($tipo_necessidade) {
        case '1': $necessidade_texto = 'Pessoa que precisa de ajuda'; break;
        case '2': $necessidade_texto = 'Família que precisa de ajuda'; break;
        case '3': $necessidade_texto = 'Representante de instituição'; break;
        default: $necessidade_texto = 'Outro tipo';
    }

    try {
        // ⚙️ Ajuste os nomes das colunas conforme o seu banco real
        $sql = "INSERT INTO solicitacao_ajuda 
                (Tipo_Solicitacao, Nome, Email, Telefone, Descricao, Data_Solicitacao, Status, Prioridade)
                VALUES (?, ?, ?, ?, ?, NOW(), 'Pendente', 'Normal')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$necessidade_texto, $nome, $email, $telefone, $descricao]);

        $response['success'] = true;
        $response['message'] = 'Seu pedido de ajuda foi registrado com sucesso!';
    } catch (PDOException $e) {
        $response['message'] = 'Erro ao salvar no banco: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Método de requisição inválido.';
}

echo json_encode($response);
exit;
?>
