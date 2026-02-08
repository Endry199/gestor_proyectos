</main> <style>
    /* --- FOOTER ESTILO INDEX --- */
    .landing-footer {
        background-color: var(--primary-color);
        background-image: linear-gradient(180deg, var(--primary-color) 0%, #10223d 100%);
        color: white;
        padding: 40px 0 20px 0;
        margin-top: auto;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
    }

    .footer-links {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        font-size: 0.9rem;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .footer-links a:hover {
        color: var(--accent-color);
        transform: translateY(-2px);
    }

    .copyright {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.85rem;
        text-align: center;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 20px;
        width: 100%;
    }
    
    .footer-brand span {
        color: var(--accent-color);
    }

    @media (max-width: 768px) {
        .footer-links {
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }
    }
</style>

<footer class="landing-footer">
    <div class="footer-content">
        
        <div class="footer-links">
            <a href="#">📞 Contacto</a>
            <a href="#">ℹ️ Acerca de</a>
            <a href="#">📄 Términos</a>
            <a href="#">🔒 Privacidad</a>
        </div>

        <div class="copyright">
            &copy; <?php echo date('Y'); ?> <strong>GestorProject</strong> - Sistema de Gestión de Proyectos. Todos los derechos reservados.
        </div>
    </div>
</footer>

</body>
</html>