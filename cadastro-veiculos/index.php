<?php
require_once 'VeiculoDAO.php';
$dao = new VeiculoDAO();
$veiculos = $dao->listarTodos();
$editarId = isset($_GET['editar']) ? intval($_GET['editar']) : null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Veículos</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f6f8fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
            padding: 32px 40px 40px 40px;
        }
        h1, h2 {
            color: #2d3a4b;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-wrap: wrap;
            gap: 16px 24px;
            margin-bottom: 32px;
            align-items: flex-end;
        }
        form label {
            display: flex;
            flex-direction: column;
            font-size: 15px;
            color: #444;
            flex: 1 1 180px;
        }
        form input, form select {
            margin-top: 6px;
            padding: 8px 10px;
            border: 1px solid #cfd8dc;
            border-radius: 5px;
            font-size: 15px;
            background: #f9fafb;
            transition: border-color 0.2s;
        }
        form input:focus, form select:focus {
            border-color: #1976d2;
            outline: none;
        }
        button[type="submit"], .btn-editar {
            background: #1976d2;
            color: #fff;
            border: none;
            padding: 10px 22px;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s;
        }
        button[type="submit"]:hover, .btn-editar:hover {
            background: #125ea7;
        }
        .btn-excluir {
            color: #fff;
            background: #e53935;
            border: none;
            padding: 7px 16px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
            transition: background 0.2s;
        }
        .btn-excluir:hover {
            background: #b71c1c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px 8px;
            text-align: center;
        }
        th {
            background-color: #e3eaf2;
            color: #2d3a4b;
            font-weight: 600;
        }
        tr:nth-child(even) { background-color: #f7fafd; }
        tr:hover { background-color: #eaf3fb; }
        @media (max-width: 700px) {
            .container { padding: 16px; }
            form { flex-direction: column; gap: 10px; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Cadastro de Veículos</h1>
    <form action="processa_cadastro.php" method="post">
        <label>Marca:
            <input type="text" name="marca" required>
        </label>
        <label>Modelo:
            <input type="text" name="modelo" required>
        </label>
        <label>Ano:
            <input type="number" name="ano" required>
        </label>
        <label>Placa:
            <input type="text" name="placa" required>
        </label>
        <label>Cor:
            <input type="text" name="cor" required>
        </label>
        <label>Tipo de combustível:
            <select name="combustivel" required>
                <option value="Gasolina">Gasolina</option>
                <option value="Álcool">Álcool</option>
                <option value="Diesel">Diesel</option>
                <option value="Flex">Flex</option>
                <option value="Elétrico">Elétrico</option>
            </select>
        </label>
        <button type="submit">Cadastrar</button>
    </form>

    <h2>Veículos cadastrados</h2>
    <?php if (count($veiculos) > 0): ?>
    <table>
        <tr>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Ano</th>
            <th>Placa</th>
            <th>Cor</th>
            <th>Combustível</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($veiculos as $v): ?>
        <tr>
          <?php if ($editarId === intval($v['id'])): ?>
              <!-- Formulário de edição inline -->
              <form action="atualizar.php" method="post">
                  <input type="hidden" name="id" value="<?= $v['id'] ?>">
                  <td><input type="text" name="marca" value="<?= htmlspecialchars($v['marca']) ?>" required></td>
                  <td><input type="text" name="modelo" value="<?= htmlspecialchars($v['modelo']) ?>" required></td>
                  <td><input type="number" name="ano" value="<?= htmlspecialchars($v['ano']) ?>" required></td>
                  <td><input type="text" name="placa" value="<?= htmlspecialchars($v['placa']) ?>" required></td>
                  <td><input type="text" name="cor" value="<?= htmlspecialchars($v['cor']) ?>" required></td>
                  <td>
                      <select name="combustivel" required>
                          <?php
                          $tipos = ["Gasolina", "Álcool", "Diesel", "Flex", "Elétrico"];
                          foreach ($tipos as $tipo) {
                              $sel = ($v['combustivel'] === $tipo) ? 'selected' : '';
                              echo "<option value=\"$tipo\" $sel>$tipo</option>";
                          }
                          ?>
                      </select>
                  </td>
                  <td style="white-space:nowrap;">
                      <button type="submit">Salvar</button>
                      <a href="index.php" class="btn-editar" style="background:#888;margin-left:5px;text-decoration:none;">Cancelar</a>
                  </td>
              </form>
          <?php else: ?>
              <!-- Exibição normal -->
              <td><?= htmlspecialchars($v['marca']) ?></td>
              <td><?= htmlspecialchars($v['modelo']) ?></td>
              <td><?= htmlspecialchars($v['ano']) ?></td>
              <td><?= htmlspecialchars($v['placa']) ?></td>
              <td><?= htmlspecialchars($v['cor']) ?></td>
              <td><?= htmlspecialchars($v['combustivel']) ?></td>
              <td style="white-space:nowrap;">
                  <!-- Botão Editar -->
                  <a href="?editar=<?= $v['id'] ?>" class="btn-editar" style="margin-right:5px;">Editar</a>

                  <!-- Botão Excluir -->
                  <form action="excluir.php" method="post" style="display:inline;" onsubmit="return confirm('Tem certeza que deseja excluir este veículo?');">
                      <input type="hidden" name="id" value="<?= $v['id'] ?>">
                      <button type="submit" class="btn-excluir">Excluir</button>
                  </form>
              </td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
    <p>Nenhum veículo cadastrado.</p>
    <?php endif; ?>
</div>
</body>
</html>