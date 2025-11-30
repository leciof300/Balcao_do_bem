<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$response = ['success' => false, 'message' => 'Erro desconhecido.'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Método inválido.';
    echo json_encode($response);
    exit;
}

// --- 1. Sanitização e Validação dos Dados do Doador ---
$nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
$telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

if (!$nome || !$telefone || !$email) {
    $response['message'] = 'Dados pessoais inválidos ou incompletos.';
    echo json_encode($response);
    exit;
}

// --- 2. Sanitização dos Dados da Doação ---
$tipo_doacao = filter_input(INPUT_POST, 'tipo_doacao', FILTER_SANITIZE_STRING);
$detalhes_doacao = filter_input(INPUT_POST, 'detalhes', FILTER_SANITIZE_STRING);

if (!$tipo_doacao || !$detalhes_doacao) {
    $response['message'] = 'Detalhes da doação são obrigatórios.';
    echo json_encode($response);
    exit;
}

$pdo->beginTransaction();

try {
    // --- 3. Inserir ou Encontrar o Doador ---
    // Verifica se o doador já existe pelo e-mail
    $stmt = $pdo->prepare("SELECT id FROM doadores WHERE email = ?");
    $stmt->execute([$email]);
    $doador = $stmt->fetch();

    if ($doador) {
        $doador_id = $doador['id'];
        // Opcional: Atualizar dados do doador existente
        $updateStmt = $pdo->prepare("UPDATE doadores SET nome = ?, telefone = ? WHERE id = ?");
        $updateStmt->execute([$nome, $telefone, $doador_id]);
    } else {
        // Insere novo doador se não existir
        $insertStmt = $pdo->prepare("INSERT INTO doadores (nome, email, telefone) VALUES (?, ?, ?)");
        $insertStmt->execute([$nome, $email, $telefone]);
        $doador_id = $pdo->lastInsertId();
    }

    // --- 4. Processar e Inserir a Doação ---
    $comprovante_path = null;

    // Se for doação em dinheiro e um arquivo foi enviado
    if ($tipo_doacao === 'dinheiro' && isset($_FILES['comprovante']) && $_FILES['comprovante']['error'] == 0) {
        $upload_dir = __DIR__ . '/../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $file_extension = pathinfo($_FILES['comprovante']['name'], PATHINFO_EXTENSION);
        $comprovante_filename = 'comprovante_' . $doador_id . '_' . time() . '.' . $file_extension;
        $comprovante_path = 'uploads/' . $comprovante_filename;

        if (!move_uploaded_file($_FILES['comprovante']['tmp_name'], $upload_dir . $comprovante_filename)) {
            throw new Exception('Falha ao mover o arquivo de comprovante.');
        }
    }

    // Prepara a inserção na tabela 'doacoes'
    $sql = "INSERT INTO doacoes (doador_id, tipo_doacao, descricao, comprovante_path, data_doacao) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$doador_id, $tipo_doacao, $detalhes_doacao, $comprovante_path]);

    // Confirma a transação
    $pdo->commit();

    $response['success'] = true;
    $response['message'] = 'Doação registrada com sucesso! Muito obrigado.';

} catch (Exception $e) {
    // Desfaz a transação em caso de erro
    $pdo->rollBack();
    $response['message'] = 'Erro ao processar a doação: ' . $e->getMessage();
}

echo json_encode($response);
?>