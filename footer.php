<footer class="main-footer">
    <div class="container-footer">
        
        <div class="footer-col">
            <h3>Contato</h3>
            <p><strong>Telefone:</strong> (11) 99876-5432</p>
            <p><strong>Email:</strong> contato@etec.sp.gov.br</p>
            <p><strong>Endereço:</strong> Av. da Escola, 123 - Centro</p>
        </div>

        <div class="footer-col">
            <h3>Horário de Atendimento</h3>
            <p>Segunda a Sexta: 08:00 às 17:00</p>
            <p>Sábado: 08:00 às 12:00</p>
            <p>Domingo: Fechado</p>
        </div>

        <div class="footer-col social-area">
            <h3>Siga-nos</h3>
            <div class="social-icons">
                <a href="#" target="_blank">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/instagram.png" alt="Instagram">
                </a>
                <a href="#" target="_blank">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/facebook.png" alt="Facebook">
                </a>
                <a href="#" target="_blank">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/whatsapp.png" alt="WhatsApp">
                </a>
            </div>
        </div>

    </div>

    <div class="copyright">
        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> - Todos os direitos reservados.</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>