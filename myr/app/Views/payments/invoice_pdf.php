<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { display:flex; justify-content:space-between; margin-bottom:16px; }
        .title { font-size: 18px; font-weight: bold; }
        .box { border:1px solid #ddd; padding:10px; border-radius:6px; }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        th, td { border-bottom:1px solid #eee; padding:8px; text-align:left; }
        .right { text-align:right; }
        .total { font-weight:bold; font-size: 16px; }
    </style>
    <title>Factura #<?= htmlspecialchars($order['id']) ?> - MenuHub</title>
    <link rel="icon" type="image/png" href="<?= base_url('images/Menu.png') ?>">
    </head>
<body>
<?php
$deliveryMethod = $order['delivery_method'] ?? 'delivery';
$deliveryLabel = $deliveryMethod === 'pickup' ? 'Recoger en tienda' : 'Envío a domicilio';
$deliveryAddress = $order['delivery_address'] ?? ($deliveryMethod === 'pickup' ? 'Recoger en tienda' : 'Dirección pendiente');
$deliveryNote = $order['delivery_note'] ?? '';
$deliveryMessage = $deliveryMethod === 'pickup'
    ? 'Tu pedido estará disponible para recoger en la tienda.'
    : 'Tu pedido está en camino a la dirección indicada.';
?>
    <div class="header">
        <div class="title">Factura</div>
        <div>Orden #<?= htmlspecialchars($order['id']) ?> · <?= htmlspecialchars($order['created_at']) ?></div>
    </div>

    <div class="box">
        <table>
            <tr>
                <td>
                    <strong>Cliente</strong><br>
                    <?= htmlspecialchars($order['username'] ?? 'Usuario') ?><br>
                    <?= htmlspecialchars($order['email'] ?? '') ?><br>
                    <?= htmlspecialchars($order['user_phone'] ?? '') ?>
                </td>
                <td class="right">
                    <strong>Pago</strong><br>
                    Estado: Completado<br>
                    <?php if (!empty($payment)): ?>
                    Método: <?= htmlspecialchars($payment['card_brand']) ?> •••• <?= htmlspecialchars($payment['card_last4']) ?><br>
                    Autorización: <?= htmlspecialchars($payment['authorization_code']) ?>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>Entrega</strong><br>
                    <?= htmlspecialchars($deliveryLabel) ?><br>
                    <?= htmlspecialchars($deliveryAddress) ?><br>
                    <?php if (!empty($deliveryNote)): ?>
                        Nota: <?= htmlspecialchars($deliveryNote) ?><br>
                    <?php endif; ?>
                    <?= htmlspecialchars($deliveryMessage) ?>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th class="right">Cantidad</th>
                <th class="right">Precio</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $it): $sub = ($it['subtotal'] ?? ($it['price']*$it['quantity'])); ?>
            <tr>
                <td><?= htmlspecialchars($it['nombre'] ?? ('Producto #' . $it['product_id'])) ?></td>
                <td class="right"><?= (int)$it['quantity'] ?></td>
                <td class="right">$<?= number_format((float)$it['price'], 2) ?></td>
                <td class="right">$<?= number_format($sub, 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="right">Subtotal</td>
                <td class="right">$<?= number_format($subtotal, 2) ?></td>
            </tr>
            <tr>
                <td colspan="3" class="right">Envío</td>
                <td class="right">$<?= number_format($shippingCost, 2) ?></td>
            </tr>
            <tr>
                <td colspan="3" class="right total">Total</td>
                <td class="right total">$<?= number_format($total, 2) ?></td>
            </tr>
        </tfoot>
    </table>

    <p style="margin-top:20px;">Gracias por tu compra · MenuHub</p>
</body>
</html>


