<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de compra</title>
    <style>
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background-color: #f7f9fc;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 640px;
            margin: 0 auto;
            padding: 32px 24px;
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
        }
        .header {
            text-align: center;
            margin-bottom: 32px;
        }
        .header h1 {
            margin: 12px 0 0;
            color: #0f172a;
        }
        .summary,
        .items,
        .total,
        .footer {
            margin-bottom: 24px;
        }
        .summary div {
            margin-bottom: 6px;
            color: #475569;
            font-size: 14px;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            color: #0f172a;
            background: #dbeafe;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #94a3b8;
            padding-bottom: 8px;
        }
        td {
            padding: 12px 0;
            border-top: 1px solid #e2e8f0;
            font-size: 14px;
            color: #0f172a;
        }
        .item-name {
            font-weight: 600;
            color: #1e293b;
        }
        .total {
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: baseline;
        }
        .total span:first-child {
            color: #475569;
            font-size: 16px;
        }
        .total span:last-child {
            font-size: 24px;
            font-weight: 700;
            color: #2563eb;
        }
        .button {
            display: inline-block;
            margin-top: 8px;
            padding: 14px 28px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            text-decoration: none;
            border-radius: 999px;
            font-weight: 600;
        }
        .footer {
            text-align: center;
            font-size: 13px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <?php
        $deliveryMethod = $order['delivery_method'] ?? 'delivery';
        $deliveryLabel = $deliveryMethod === 'pickup' ? 'Recoger en tienda' : 'Envío a domicilio';
        $deliveryAddress = $order['delivery_address'] ?? ($deliveryMethod === 'pickup' ? 'Recoger en tienda' : 'Dirección pendiente');
        $deliveryNote = $order['delivery_note'] ?? '';
        $deliveryMessage = $deliveryMethod === 'pickup'
            ? 'Tu pedido estará listo para ser recogido en la tienda muy pronto.'
            : 'Tu pedido está en camino hacia la dirección indicada.';
    ?>
    <div class="container">
        <div class="header">
            <img src="<?= base_url('images/logo.png') ?>" alt="MenuHub" height="52">
            <h1>¡Gracias por tu compra, <?= esc($username ?: 'Usuario') ?>!</h1>
            <span class="badge">Pedido #<?= esc($order['id'] ?? '-') ?></span>
        </div>

        <div class="summary">
            <div><strong>Fecha:</strong> <?= isset($order['created_at']) ? date('d/m/Y H:i', strtotime($order['created_at'])) : date('d/m/Y H:i') ?></div>
            <div><strong>Método:</strong> <?= esc($payment['card_brand'] ?? 'Tarjeta') ?> •••• <?= esc($payment['card_last4'] ?? '0000') ?></div>
            <div><strong>Autorización:</strong> <?= esc($payment['authorization_code'] ?? '—') ?></div>
            <div><strong>Entrega:</strong> <?= esc($deliveryLabel) ?></div>
            <div><strong>Dirección:</strong> <?= esc($deliveryAddress) ?></div>
            <?php if (!empty($deliveryNote)): ?>
            <div><strong>Notas:</strong> <?= esc($deliveryNote) ?></div>
            <?php endif; ?>
            <div><?= esc($deliveryMessage) ?></div>
        </div>

        <div class="items">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th style="text-align:center;">Cantidad</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="item-name"><?= esc($item['nombre'] ?? ('Producto #' . $item['product_id'])) ?></td>
                        <td style="text-align:center;"><?= (int)($item['quantity'] ?? 0) ?></td>
                        <td style="text-align:right;">$<?= number_format((float)($item['subtotal'] ?? ($item['price'] ?? 0) * ($item['quantity'] ?? 0)), 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="total">
            <span>Total pagado</span>
            <span>$<?= number_format((float)($payment['amount'] ?? $order['total'] ?? 0), 2) ?></span>
        </div>

        <div style="text-align:center; margin-top: 28px;">
            <a href="<?= esc($invoiceUrl) ?>" class="button">Ver factura en MenuHub</a>
        </div>

        <div class="footer">
            Si no reconoces esta compra, por favor contáctanos inmediatamente.<br>
            MenuHub &copy; <?= date('Y') ?>
        </div>
    </div>
</body>
</html>

