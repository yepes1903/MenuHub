<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('<?= base_url('carrito/contarItems') ?>')
        .then(function(response) { return response.json(); })
        .then(function(data) {
            var cartCounter = document.getElementById('cart-counter');
            var mobileCartCounter = document.getElementById('mobile-cart-counter');

            if (cartCounter) {
                cartCounter.textContent = data.count || 0;
                cartCounter.classList.toggle('hidden', (data.count || 0) === 0);
            }

            if (mobileCartCounter) {
                mobileCartCounter.textContent = data.count || 0;
                if (mobileCartCounter.classList.contains('hidden') && (data.count || 0) > 0) {
                    mobileCartCounter.classList.remove('hidden');
                }
            }
        })
        .catch(function() { /* no-op */ });
});
</script>


