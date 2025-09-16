            </div> <!-- Fechando main-content -->
        </div> <!-- Fechando row -->
    </div> <!-- Fechando container-fluid -->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Função para confirmar exclusões
        function confirmDelete(message = 'Tem certeza que deseja excluir este item?') {
            return confirm(message);
        }
        
        // Função para atualizar status do pedido
        function updateOrderStatus(orderId, status) {
            if (confirm('Confirmar alteração de status?')) {
                $.post('api/update-order-status.php', {
                    order_id: orderId,
                    status: status
                }, function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Erro ao atualizar status: ' + response.message);
                    }
                }, 'json');
            }
        }
        
        // Auto-refresh para página de pedidos
        if (window.location.pathname.includes('pedidos.php')) {
            setInterval(function() {
                // Recarregar apenas a tabela de pedidos se existir
                if (document.getElementById('orders-table')) {
                    location.reload();
                }
            }, 30000); // 30 segundos
        }
    </script>
</body>
</html>

