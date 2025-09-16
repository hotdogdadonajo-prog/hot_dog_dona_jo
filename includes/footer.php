    </div> <!-- Fechando container do header -->
    
    <footer class="mt-5 py-4" style="background-color: var(--dark-color); color: white;">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-hamburger"></i> Hot Dog da Dona Jo</h5>
                    <p>Os melhores lanches da região com entrega rápida e sabor incomparável!</p>
                </div>
                <div class="col-md-4">
                    <h5>Contato</h5>
                    <p><i class="fas fa-phone"></i> (19) 3565-2511</p>
                    <p><i class="fab fa-whatsapp"></i> (19) 992387769</p>
                    <p><i class="fas fa-map-marker-alt"></i> Rua Visconde Do Rio Branco, 540<br>Centro - Pirassununga - SP</p>
                </div>
                <div class="col-md-4">
                    <h5>Horários</h5>
                    <p>Domingo a Sábado<br>Das 17:45 às 22:30</p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram fa-2x"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2025 Hot Dog da Dona Jo. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>
    
    <!-- Cart Total Display -->
    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
    <div class="cart-total">
        <div>Total: <span id="cart-total"><?php echo formatPrice(calculateCartTotal($_SESSION['cart'])); ?></span></div>
        <a href="carrinho.php" class="btn btn-sm btn-dark mt-2">Ver Carrinho</a>
    </div>
    <?php endif; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Função para atualizar contador do carrinho
        function updateCartCount() {
            $.get('api/cart-count.php', function(data) {
                $('#cart-count').text(data.count);
                if (data.total > 0) {
                    $('#cart-total').text('R$ ' + data.total.toFixed(2).replace('.', ','));
                }
            });
        }
        
        // Função para adicionar produto ao carrinho
        function addToCart(productId, quantity, options, observations) {
            $.post('api/add-to-cart.php', {
                product_id: productId,
                quantity: quantity,
                options: options,
                observations: observations
            }, function(response) {
                if (response.success) {
                    updateCartCount();
                    alert('Produto adicionado ao carrinho!');
                } else {
                    alert('Erro ao adicionar produto: ' + response.message);
                }
            }, 'json');
        }
        
        // Atualizar contador ao carregar a página
        $(document).ready(function() {
            updateCartCount();
        });
    </script>
</body>
</html>

