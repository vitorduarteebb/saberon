<footer class="footer">
    <div class="footer-content">
        <div class="footer-copyright">
            Copyright © 2025 - Saber On. Todos os direitos reservados.
        </div>
        <div class="footer-links">
            <a href="#">Termos de Uso - Saber On</a>
            <a href="#">Suporte</a>
        </div>
    </div>
</footer>

<style>
/* Footer Styles */
.footer {
    background: #000000;
    padding: 2rem;
    border-top: 1px solid #333;
    margin-top: auto;
}

.footer-content {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.footer-copyright {
    color: #9ca3af;
    font-size: 0.875rem;
}

.footer-links {
    display: flex;
    gap: 2rem;
}

.footer-links a {
    color: #9ca3af;
    text-decoration: underline;
    font-size: 0.875rem;
    transition: color 0.2s;
}

.footer-links a:hover {
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .footer-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }

    .footer-links {
        justify-content: center;
    }
}
</style>
